@extends('admin.layouts.admin')

@section('title', 'Biblioteca de apps y archivos')

@section('content')
@php
    $types = ['android_app' => 'Aplicación Android', 'app' => 'Aplicación', 'file' => 'Archivo'];
    $size = fn ($bytes) => ! $bytes ? '—' : ($bytes < 1048576 ? round($bytes / 1024).' KB' : number_format($bytes / 1048576, 1).' MB');
@endphp

<style>
    .ka{display:grid;gap:16px}
    .ka-form{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;align-items:end}
    .ka-form label{display:grid;gap:4px;font-size:13px}
    .ka-form [hidden]{display:none}
    .ka-bar{display:flex;flex-wrap:wrap;gap:8px}
    .ka-bar input{width:260px}
    .ka-bar select{width:200px}
    .ka-scroll{overflow-x:auto}
    .ka-muted{color:var(--g4-ink-muted);font-size:12.5px}
    .ka-danger{color:#dc2626}
</style>

<div class="ka">
    @if ($errors->any())
        <div class="card card-body ka-danger" role="alert">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <section class="card">
        <div class="card-header">Subir a la biblioteca</div>
        <form class="card-body ka-form" id="ka-upload" method="POST" action="{{ route('admin.apps.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="platform" value="android">
            <label>Tipo
                <select name="type" id="ka-type">
                    <option value="android_app" @selected(old('type') !== 'file')>Aplicación Android (APK)</option>
                    <option value="file" @selected(old('type') === 'file')>Archivo</option>
                </select>
            </label>
            <label>Nombre<input type="text" name="name" value="{{ old('name') }}" maxlength="255" required></label>
            <label data-app>Paquete<input type="text" name="package_name" value="{{ old('package_name') }}" placeholder="com.ejemplo.app" required></label>
            <label data-app>Versión<input type="text" name="version_name" value="{{ old('version_name') }}" placeholder="1.2.3"></label>
            <label data-app>Código de versión<input type="number" name="version_code" value="{{ old('version_code') }}" min="0"></label>
            <label>URL de origen (opcional)<input type="url" name="source_url" value="{{ old('source_url') }}" placeholder="https://"></label>
            <label>Archivo (máx. 500 MB)<input type="file" name="file" id="ka-file" accept=".apk" required></label>
            <button class="btn btn-primary" id="ka-submit">Subir</button>
        </form>
    </section>

    <form class="ka-bar" method="GET" action="{{ route('admin.apps.index') }}" role="search">
        <input type="search" name="q" value="{{ $search }}" placeholder="Buscar nombre o paquete" aria-label="Buscar">
        <select name="type" aria-label="Filtrar por tipo">
            <option value="">Todos los tipos</option>
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline">Filtrar</button>
    </form>

    <section class="card ka-scroll">
        <table class="table">
            <thead><tr><th>Nombre</th><th>Tipo</th><th>Versión</th><th>Tamaño</th><th>SHA-256</th><th>Subido</th><th>Acciones</th></tr></thead>
            <tbody>
            @forelse ($assets as $asset)
                <tr>
                    <td>
                        <strong>{{ $asset->name }}</strong>
                        <div class="ka-muted">{{ $asset->type === 'file' ? $asset->file_name : $asset->package_name }}</div>
                    </td>
                    <td>{{ $types[$asset->type] ?? $asset->type }}</td>
                    <td>
                        {{ $asset->version_name ?: '—' }}
                        @if ($asset->version_code !== null)<div class="ka-muted">Código {{ $asset->version_code }}</div>@endif
                    </td>
                    <td>{{ $size($asset->size_bytes) }}</td>
                    <td><code title="{{ $asset->sha256 }}">{{ $asset->sha256 ? substr($asset->sha256, 0, 12).'…' : '—' }}</code></td>
                    <td>{{ $asset->created_at?->format('d/m/Y') }}</td>
                    <td>
                        <div class="ka-bar">
                            @if (preg_match('#^https?://#i', (string) $asset->source_url))
                                <a class="btn btn-outline" href="{{ $asset->source_url }}" target="_blank" rel="noreferrer">Origen</a>
                            @endif
                            <form method="POST" action="{{ route('admin.apps.destroy', $asset) }}" onsubmit="return confirm('¿Quitar de la biblioteca?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-ghost ka-danger">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">{{ $search || $type ? 'Nada coincide con el filtro.' : 'La biblioteca está vacía. Sube la primera app o archivo.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>

    {{ $assets->links() }}
</div>
@endsection

@push('scripts')
<script>
(function () {
    const type = document.getElementById('ka-type');
    const file = document.getElementById('ka-file');

    function sync() {
        const app = type.value !== 'file';
        document.querySelectorAll('[data-app]').forEach((label) => {
            label.hidden = !app;
            label.querySelector('input').disabled = !app;
        });
        file.accept = app ? '.apk' : '';
    }

    type.addEventListener('change', () => { file.value = ''; sync(); });
    document.getElementById('ka-upload').addEventListener('submit', () => {
        const button = document.getElementById('ka-submit');
        button.disabled = true;
        button.textContent = 'Subiendo…';
    });
    sync();
})();
</script>
@endpush