<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DeviceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $devices = DB::table('devices')
            ->whereNull('deleted_at')
            ->when($search !== '', fn ($query) => $query->where(function ($w) use ($search) {
                foreach (['name', 'model', 'serial_number', 'imei', 'imei2'] as $column) {
                    $w->orWhere($column, 'like', "%{$search}%");
                }
            }))
            ->orderByDesc('last_seen_at')
            ->paginate(20)
            ->withQueryString();

        $configurations = DB::table('configurations')->whereNull('deleted_at')->orderBy('name')->get(['id', 'name', 'platform']);

        return view('admin.devices.index', compact('devices', 'search', 'configurations'));
    }

    public function destroy(string $device)
    {
        $this->find($device);

        DB::table('devices')->where('id', $device)->update([
            'revoked_at' => now(),
            'reset_id' => null,
            'reset_status' => null,
            'deleted_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('status', 'Dispositivo eliminado.');
    }

    public function rename(Request $request, string $device)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255']]);
        $this->find($device);
        $this->save($device, ['name' => trim($data['name'])]);

        return back()->with('status', 'Nombre actualizado.');
    }

    public function configuration(Request $request, string $device)
    {
        $data = $request->validate([
            'configuration_id' => ['nullable', 'id', 'exists:configurations,id'],
        ]);
        $row = $this->find($device);
        $id = $data['configuration_id'] ?? null;

        if ($id && ! DB::table('configurations')->where('id', $id)
            ->where('platform', $row->platform)->whereNull('deleted_at')->exists()) {
            return back()->withErrors('La configuración no es válida para este dispositivo.');
        }

        $this->save($device, ['configuration_id' => $id]);

        return back()->with('status', 'Configuración actualizada.');
    }

    public function command(Request $request, string $device)
    {
        $data = $request->validate([
            'type' => ['required', 'in:agent_update,set_volume,set_brightness'],
            'value' => ['required_unless:type,agent_update', 'nullable', 'integer', 'min:0', 'max:100'],
        ]);
        $row = $this->active($device);

        if ($data['type'] === 'agent_update') {
            $release = DB::table('agent_releases')->where('platform', $row->platform)
                ->where('active', 1)->orderByDesc('version_code')->first();

            if (! $release || $release->version_code <= $row->agent_version_code) {
                return back()->withErrors('No hay una versión más nueva del agente.');
            }
            $payload = [
                'version' => $release->version,
                'version_code' => $release->version_code,
                'apk_sha256' => $release->apk_sha256,
                'forced' => false,
            ];
        } else {
            if ($row->configuration_id) {
                return back()->withErrors('Cambia volumen y brillo en la configuración del dispositivo.');
            }
            $payload = ['value' => (int) $data['value']];
        }

        DB::transaction(function () use ($row, $data, $payload) {
            DB::table('device_commands')->where('device_id', $row->id)
                ->where('type', $data['type'])->where('status', 'pending')
                ->update(['status' => 'cancelled', 'completed_at' => now(), 'updated_at' => now()]);

            DB::table('device_commands')->insert([
                'id' => (string) Str::id(),
                'device_id' => $row->id,
                'user_id' => auth()->id(),
                'type' => $data['type'],
                'payload' => json_encode($payload),
                'status' => 'pending',
                'expires_at' => now()->addDay(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('status', 'Comando en cola.');
    }

    public function reset(string $device)
    {
        $row = $this->active($device);

        if (! in_array($row->reset_status, ['pending', 'dispatched'], true)) {
            $this->save($device, [
                'reset_id' => (string) Str::id(),
                'reset_status' => 'pending',
                'reset_error' => null,
            ]);
        }

        return back()->with('status', 'Restablecimiento solicitado.');
    }

    public function cancelReset(string $device)
    {
        $changed = DB::table('devices')->where('id', $device)->where('reset_status', 'pending')
            ->update(['reset_id' => null, 'reset_status' => null, 'reset_error' => null, 'updated_at' => now()]);

        return $changed
            ? back()->with('status', 'Restablecimiento cancelado.')
            : back()->withErrors('El comando ya se envió o no hay ninguno pendiente.');
    }

    public function revoke(string $device)
    {
        $this->active($device);
        $this->save($device, ['revoked_at' => now()]);

        return back()->with('status', 'Dispositivo revocado.');
    }

    private function find(string $id): object
    {
        $device = DB::table('devices')->where('id', $id)->whereNull('deleted_at')->first();
        abort_if(! $device, 404);

        return $device;
    }

    private function active(string $id): object
    {
        $device = $this->find($id);
        abort_if($device->revoked_at !== null, 409, 'El dispositivo está revocado.');

        return $device;
    }

    private function save(string $id, array $values): void
    {
        DB::table('devices')->where('id', $id)->update($values + ['updated_at' => now()]);
    }
}