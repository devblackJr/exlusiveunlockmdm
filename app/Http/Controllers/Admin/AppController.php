<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\KioskAssetController as ApiKioskAssetController;
use App\Models\KioskAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $type = (string) $request->query('type');

        $assets = KioskAsset::query()
            ->whereIn('platform', ['android', 'all'])
            ->whereIn('type', ['app', 'android_app', 'file'])
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('package_name', 'like', "%{$search}%")))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.apps.index', compact('assets', 'search', 'type'));
    }

    /** Reutiliza la validación y el guardado del controlador de la API. */
    public function store(): RedirectResponse
    {
        app()->call([app(ApiKioskAssetController::class), 'store']);

        return redirect()->route('admin.apps.index')->with('status', 'Añadido a la biblioteca.');
    }

    public function destroy(KioskAsset $asset): RedirectResponse
    {
        app()->call([app(ApiKioskAssetController::class), 'destroy'], [KioskAsset::class => $asset]);

        return redirect()->route('admin.apps.index')->with('status', 'Eliminado de la biblioteca.');
    }
}