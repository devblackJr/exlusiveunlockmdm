@extends('admin.layouts.admin')

@section('title', 'Herramientas')

@push('styles')
<style>
.stack { display: grid; gap: 16px; }
.muted { color: var(--g4-ink-muted); }
.card { overflow: hidden; margin-bottom: 16px; }
.card-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
.card-title { margin: 0; font-size: 14.5px; font-weight: 650; color: var(--g4-ink); }
.f-label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: var(--g4-ink); }
.f-input { width: 100%; padding: 8px 12px; border: 1px solid var(--g4-border); border-radius: 8px; background: transparent; color: var(--g4-ink); font: inherit; }
.f-input:focus { outline: none; border-color: var(--g4-accent); }
.src-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 12px; }
.src-opt { border: 1px solid var(--g4-border); border-radius: var(--g4-radius); padding: 14px; cursor: pointer; }
.src-opt.active { border-color: var(--g4-accent); background: var(--g4-accent-soft); }
.src-opt .body { margin-top: 12px; }
.chip { display: inline-block; padding: 2px 10px; border-radius: 999px; border: 1px solid var(--g4-border); color: var(--g4-ink-muted); font-size: 11.5px; font-weight: 600; white-space: nowrap; }
.chip-strong { background: var(--g4-accent-soft); border-color: var(--g4-accent-line); color: var(--g4-accent); }
.table-responsive { overflow-x: auto; }
.table td.wrap { overflow-wrap: anywhere; max-width: 320px; }
.table .empty-row td { padding: 28px 14px; text-align: center; color: var(--g4-ink-muted); }
.btn-sm { padding: 5px 11px; font-size: 12.5px; border-radius: 8px; }
.dash-ok, .dash-err { display: flex; gap: 10px; padding: 12px; border-radius: var(--g4-radius); font-weight: 600; font-size: 13.5px; margin-bottom: 16px; }
.dash-ok { background: var(--g4-accent-soft); color: var(--g4-accent); }
.dash-err { background: rgba(229,83,61,.08); border: 1px solid rgba(229,83,61,.35); color: #c9402b; }
</style>
@endpush

@section('content')

@if(session('status'))
    <div class="dash-ok">{{ session('status') }}</div>
@endif
@if($errors->any())
    <div class="dash-err">
        <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    </div>
@endif

{{-- ============ Agregar herramienta ============ --}}
<div class="card">
    <div class="card-header"><h2 class="card-title">Agregar herramienta descargable</h2></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.tools.store') }}" enctype="multipart/form-data" class="stack">
            @csrf

            <div>
                <label class="f-label" for="tool_name">Nombre de la herramienta</label>
                <input class="f-input" id="tool_name" type="text" name="tool_name" value="{{ old('tool_name') }}" placeholder="Ej. Herramienta v2.0" required>
            </div>

            @php $src = old('tool_source', 'file'); @endphp
            <div class="src-grid">
                <div class="src-opt {{ $src === 'file' ? 'active' : '' }}" data-option="file">
                    <label class="f-label" style="cursor:pointer">
                        <input type="radio" name="tool_source" value="file" @checked($src === 'file')> Subir archivo local
                    </label>
                    <div class="body" id="file_input_group">
                        <input class="f-input" type="file" name="tool_file" accept=".apk,.zip,.exe">
                        <small class="muted">APK / ZIP / EXE · máx. 100 MB</small>
                    </div>
                </div>

                <div class="src-opt {{ $src === 'link' ? 'active' : '' }}" data-option="link">
                    <label class="f-label" style="cursor:pointer">
                        <input type="radio" name="tool_source" value="link" @checked($src === 'link')> URL externa
                    </label>
                    <div class="body" id="link_input_group">
                        <input class="f-input" type="url" name="tool_link" value="{{ old('tool_link') }}" placeholder="https://example.com/downloads/tool.zip">
                    </div>
                </div>
            </div>

            <div class="muted" style="font-size:12.5px">
                Límites de PHP: <code>upload_max_filesize = {{ ini_get('upload_max_filesize') }}</code> ·
                <code>post_max_size = {{ ini_get('post_max_size') }}</code>.
                Para archivos más grandes ajusta <code>php.ini</code> o <code>.htaccess</code>.
            </div>

            <div><button type="submit" class="btn">Guardar herramienta</button></div>
        </form>
    </div>
</div>

{{-- ============ Listado ============ --}}
<div class="card">
    <div class="card-header"><h2 class="card-title">Herramientas activas ({{ $tools->count() }})</h2></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>ID</th><th>Nombre</th><th>Tipo</th><th>Ruta / Enlace</th><th>Fecha</th><th></th></tr></thead>
            <tbody>
            @forelse($tools as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td><strong>{{ $t->name }}</strong></td>
                    <td><span class="chip {{ $t->type === 'file' ? 'chip-strong' : '' }}">{{ $t->type === 'file' ? 'Archivo' : 'Enlace' }}</span></td>
                    <td class="wrap"><a href="{{ $t->path }}" target="_blank" rel="noopener noreferrer">{{ $t->path }}</a></td>
                    <td><small>{{ $t->created_at?->format('d/m/Y H:i') }}</small></td>
                    <td>
                        <form method="POST" action="{{ route('admin.tools.destroy', $t) }}" onsubmit="return confirm('¿Eliminar definitivamente esta herramienta?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr class="empty-row"><td colspan="6">No hay herramientas registradas. ¡Agrega una arriba!</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
(function () {
    const radios = document.querySelectorAll('input[name="tool_source"]');
    const opts   = document.querySelectorAll('.src-opt');
    const fileG  = document.getElementById('file_input_group');
    const linkG  = document.getElementById('link_input_group');

    function update() {
        const isFile = document.querySelector('input[name="tool_source"]:checked').value === 'file';
        fileG.style.display = isFile ? 'block' : 'none';
        linkG.style.display = isFile ? 'none' : 'block';
        opts.forEach(o => o.classList.toggle('active', o.dataset.option === (isFile ? 'file' : 'link')));
    }
    opts.forEach(o => o.addEventListener('click', () => {
        o.querySelector('input[type="radio"]').checked = true;
        update();
    }));
    radios.forEach(r => r.addEventListener('change', update));
    update();
})();
</script>
@endsection
