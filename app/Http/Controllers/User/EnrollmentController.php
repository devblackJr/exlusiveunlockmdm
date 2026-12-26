<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Configuration;
use App\Models\Enrollment;
use App\Services\ProvisioningQr;
use App\Services\ConfigurationEnrollment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    /** Sin 0, O, 1 ni I para evitar confusiones al escribirlo. */
    private const CODE_CHARS = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    private const CODE_LENGTH = 12;

    public function page(Request $request)
    {
        $user = $this->actor($request);
        $balanceColumn = $this->balanceColumn();

        // Solo las configuraciones propias.
        $configurations = Configuration::query()
            ->where('user_id', $user->getKey())
            ->where('platform', 'android')
            ->latest()
            ->get()
            ->map(fn (Configuration $c) => [
                'id' => $c->id,
                'name' => $c->name,
            ])
            ->values();

        return view('user.customer_enrollment', [
            'configurations' => $configurations,
            'cost' => (int) config('mdm.enrollment_cost', 5),
            'balance' => (float) ($user->{$balanceColumn} ?? 0),
            'enrollments' => $this->userEnrollments(
                (string) $user->getKey()
            ),
        ]);
    }

    /** Lista JSON de los enrollments del usuario. */
    public function index(Request $request): JsonResponse
    {
        $user = $this->actor($request);

        return response()
            ->json($this->userEnrollments((string) $user->getKey()))
            ->header('Cache-Control', 'no-store, private');
    }

    /** Muestra nuevamente el QR sin cobrar. */
    public function show(
        Request $request,
        string $enrollment
    ): JsonResponse {
        $userId = (string) $this->actor($request)->getKey();

        $e = Enrollment::query()
            ->where('id', $enrollment)
            ->where('user_id', $userId)
            ->firstOrFail();

        if ($e->status !== 'active' || ! $e->qr_text) {
            throw ValidationException::withMessages([
                'enrollment' => 'This QR code is no longer valid. Re-enroll the device to generate a new one.',
            ]);
        }

        return response()->json([
            'id' => $e->id,
            'configuration_id' => $e->configuration_id,
            'imei' => $e->imei,
            'qr_text' => $e->qr_text,
            'code' => $e->enrollment_code,
            'charged' => false,
            'cost' => 0,
        ])->header('Cache-Control', 'no-store, private');
    }

public function store(Request $request, ProvisioningQr $qr): JsonResponse
{
    $data = $request->validate([
        'configuration_id' => ['required', 'integer'],
        'imei' => ['required', 'digits:15'],
        'regenerate' => ['nullable', 'boolean'],
    ]);

    if (! $this->luhnValid($data['imei'])) {
        throw ValidationException::withMessages(['imei' => 'Invalid IMEI.']);
    }

    $actor = $this->actor($request);

    $configuration = Configuration::query()
        ->where('user_id', $actor->getKey())
        ->where('platform', 'android')
        ->findOrFail($data['configuration_id']);

    $column = $this->balanceColumn();
    $cost = (int) config('mdm.enrollment_cost', 5);

    return DB::transaction(function () use ($actor, $configuration, $data, $qr, $column, $cost) {
        // Bloquea al usuario para evitar cobros dobles
        $user = $actor->newQuery()->lockForUpdate()->findOrFail($actor->getKey());

        $previous = Enrollment::query()
            ->where('user_id', $user->getKey())
            ->where('imei', $data['imei'])
            ->whereIn('status', ['active', 'used'])
            ->latest()
            ->first();

        $charged = false;
        $enrollment = $previous;

        $expired = $previous?->status === 'active'
            && $previous->expires_at
            && now()->gt($previous->expires_at);

        if (! $previous || $expired || ($data['regenerate'] ?? false)) {
            if ($user->{$column} < $cost) {
                throw ValidationException::withMessages(['balance' => 'Insufficient credits.']);
            }

            Enrollment::query()
                ->where('user_id', $user->getKey())
                ->where('imei', $data['imei'])
                ->where('status', 'active')
                ->update(['status' => 'revoked']);

            $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');

            $enrollment = Enrollment::query()->create([
                'user_id' => $user->getKey(),
                'configuration_id' => $configuration->id,
                'imei' => $data['imei'],
                'token_hash' => hash('sha256', $token),
                'enrollment_code' => $this->newCode(),
                'qr_text' => $qr->generate($token, null),
                'status' => 'active',
                'expires_at' => now()->addHours((int) config('mdm.enrollment_ttl_hours', 24)),
            ]);

            $user->decrement($column, $cost);
            $charged = true;
        } elseif ($previous->status === 'used'
            || (int) $previous->configuration_id !== (int) $configuration->id) {
            throw ValidationException::withMessages([
                'imei' => 'This IMEI is already enrolled. Check "Regenerate" to create a new code.',
            ]);
        }

        return response()->json([
            'id' => $enrollment->id,
            'qr_text' => $enrollment->qr_text,
            'code' => $enrollment->enrollment_code,
            'charged' => $charged,
            'balance' => (float) $user->{$column},
        ])->header('Cache-Control', 'no-store, private');
    });
}

       

    /**
     * Genera código de enrolamiento aleatorio.
     */
    private function newCode(): string
    {
        do {
            $code = '';

            for ($i = 0; $i < self::CODE_LENGTH; $i++) {
                $code .= self::CODE_CHARS[
                    random_int(0, strlen(self::CODE_CHARS) - 1)
                ];
            }

        } while (
            Enrollment::query()
                ->where('enrollment_code', $code)
                ->exists()
        );

        return $code;
    }
     public function configurationQr(Configuration $configuration): JsonResponse
    {
        if ($configuration->platform !== 'android') {
            throw ValidationException::withMessages(['configuration' => 'This platform uses a different enrollment procedure. See its guide.']);
        }
        $enrollment = $configuration->activeEnrollment()->firstOrFail();

        return response()->json([
            'id' => $enrollment->id,
            'configuration_id' => $configuration->id,
            'configuration_name' => $configuration->name,
            'status' => $enrollment->status,
            'expires_at' => null,
            'qr_text' => $enrollment->qr_text,
            'created_at' => $enrollment->created_at->toISOString(),
            'use_count' => $enrollment->use_count,
        ])->header('Cache-Control', 'no-store, private');
    }
    /**
     * Lista los enrollments del usuario.
     */
    private function userEnrollments(string $userId): array
    {
        $rows = Enrollment::query()
            ->where('user_id', $userId)
            ->whereNotNull('imei')
            ->latest('created_at')
            ->limit(200)
            ->get([
                'id',
                'configuration_id',
                'imei',
                'status',
                'device_id',
                'used_at',
                'created_at',
            ]);

        $names = Configuration::query()
            ->whereIn(
                'id',
                $rows->pluck('configuration_id')->filter()->unique()->all()
            )
            ->pluck('name', 'id');

        return $rows->map(fn (Enrollment $e) => [
            'id' => $e->id,
            'configuration_id' => $e->configuration_id,
            'configuration' => $names[$e->configuration_id] ?? '—',
            'imei' => $e->imei,
            'status' => $e->status,
            'created_at' => optional($e->created_at)->toIso8601String(),
            'used_at' => optional($e->used_at)->toIso8601String(),
        ])->values()->all();
    }

    /**
     * Obtener usuario autenticado.
     */
    private function actor(Request $request)
    {
        $user = $request->user() ?? auth('customer')->user();

        abort_unless($user, 401);

        return $user;
    }

    /**
     * Obtener columna de saldo configurada.
     */
    private function balanceColumn(): string
    {
        $column = (string) config('mdm.balance_column', 'balance');

        return preg_match('/^[a-zA-Z0-9_]+$/', $column)
            ? $column
            : 'balance';
    }

    /**
     * Validación IMEI mediante algoritmo Luhn.
     */
    private function luhnValid(string $imei): bool
    {
        if (! preg_match('/^\d{15}$/', $imei)) {
            return false;
        }

        $sum = 0;

        for ($i = 0; $i < 15; $i++) {
            $d = (int) $imei[14 - $i];

            if ($i % 2 === 1) {
                $d *= 2;

                if ($d > 9) {
                    $d -= 9;
                }
            }

            $sum += $d;
        }

        return $sum % 10 === 0;
    }
}
