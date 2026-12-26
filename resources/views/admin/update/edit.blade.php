@extends('admin.layouts.admin')

@section('title', 'Actualizaciones OTA')

@push('styles')
<style>
.card { overflow: hidden; margin-bottom: 16px; }
.card-header { display: flex; flex-direction: column; gap: 2px; }
.card-title { margin: 0; font-size: 14.5px; font-weight: 650; color: var(--g4-ink); }
.muted { color: var(--g4-ink-muted); }
.ota-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
.ota-col { display: grid; gap: 14px; align-content: start; }
.f-label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: var(--g4-ink); }
.f-input { width: 100%; padding: 8px 12px; border: 1px solid var(--g4-border); border-radius: 8px; background: transparent; color: var(--g4-ink); font: inherit; }
.f-input:focus { outline: none; border-color: var(--g4-accent); }
.ota-two { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.ota-preview { margin-top: 18px; padding: 14px; border-radius: var(--g4-radius); background: #14161a; }
.ota-preview strong { color: #e8e8e8; font-size: 13px; }
.ota-preview pre { margin: 8px 0 0; font-size: 12px; color: #ffd966; white-space: pre-wrap; overflow-wrap: anywhere; }
.dash-ok { padding: 12px; border-radius: var(--g4-radius); background: var(--g4-accent-soft); color: var(--g4-accent); font-weight: 600; font-size: 13.5px; margin-bottom: 16px; }
.dash-err { padding: 12px; border-radius: var(--g4-radius); background: rgba(229,83,61,.08); border: 1px solid rgba(229,83,61,.35); color: #c9402b; font-size: 13.5px; margin-bottom: 16px; }
</style>
@endpush

@section('content')
@php
    $imp   = old('update_meta_importance', $config['metadata']['importance'] ?? 'low');
    $theme = old('update_meta_theme',      $config['metadata']['theme'] ?? 'light');
@endphp

@if(session('status')) <div class="dash-ok">{{ session('status') }}</div> @endif
@if($errors->any())
    <div class="dash-err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Gestor de actualizaciones OTA (update.json)</h2>
        <small class="muted">Parámetros del aviso de actualización que verá la app cliente · Endpoint público: <code>{{ route('update.json') }}</code></small>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.update.save') }}" id="otaForm">
            @csrf
            <div class="ota-grid">
                <div class="ota-col">
                    <div>
                        <label class="f-label" for="update_version">Versión</label>
                        <input class="f-input" id="update_version" name="update_version" type="text" value="{{ old('update_version', $config['version']) }}" required>
                    </div>
                    <div>
                        <label class="f-label" for="update_status">Estado</label>
                        <input class="f-input" id="update_status" name="update_status" type="text" value="{{ old('update_status', $config['status']) }}" required>
                    </div>
                    <div>
                        <label class="f-label" for="update_url">URL de actualización</label>
                        <input class="f-input" id="update_url" name="update_url" type="url" value="{{ old('update_url', $config['url']) }}">
                    </div>
                    <div class="ota-two">
                        <div>
                            <label class="f-label" for="update_meta_importance">Importancia</label>
                            <select class="f-input" id="update_meta_importance" name="update_meta_importance">
                                @foreach(['low' => 'Baja', 'medium' => 'Media', 'high' => 'Alta', 'critical' => 'Crítica'] as $v => $l)
                                    <option value="{{ $v }}" @selected($imp === $v)>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="f-label" for="update_meta_theme">Tema</label>
                            <select class="f-input" id="update_meta_theme" name="update_meta_theme">
                                @foreach(['light' => 'Claro', 'dark' => 'Oscuro', 'dark_gold' => 'Dark Gold'] as $v => $l)
                                    <option value="{{ $v }}" @selected($theme === $v)>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="ota-col">
                    <div>
                        <label class="f-label" for="update_msg_title">Título del mensaje</label>
                        <input class="f-input" id="update_msg_title" name="update_msg_title" type="text" value="{{ old('update_msg_title', $config['display_message']['title'] ?? '') }}">
                    </div>
                    <div>
                        <label class="f-label" for="update_msg_body">Cuerpo del mensaje</label>
                        <textarea class="f-input" id="update_msg_body" name="update_msg_body" rows="4">{{ old('update_msg_body', $config['display_message']['body'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="f-label" for="update_msg_action">Texto del botón de acción</label>
                        <input class="f-input" id="update_msg_action" name="update_msg_action" type="text" value="{{ old('update_msg_action', $config['display_message']['action_text'] ?? '') }}">
                    </div>
                </div>
            </div>

            <div class="ota-preview">
                <strong>📄 Vista previa en vivo (update.json)</strong>
                <pre id="jsonPreview"></pre>
            </div>

            <div style="text-align:right; margin-top:16px">
                <button type="submit" class="btn">Publicar actualización</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const $ = id => document.getElementById(id);
    const pre = $('jsonPreview');

    function render() {
        const data = {
            version: $('update_version').value,
            status:  $('update_status').value,
            url:     $('update_url').value,
            display_message: {
                title:       $('update_msg_title').value,
                body:        $('update_msg_body').value,
                action_text: $('update_msg_action').value,
            },
            metadata: {
                importance: $('update_meta_importance').value,
                theme:      $('update_meta_theme').value,
            },
        };
        pre.textContent = JSON.stringify(data, null, 2);
    }

    document.querySelectorAll('#otaForm input, #otaForm textarea, #otaForm select')
        .forEach(el => { el.addEventListener('input', render); el.addEventListener('change', render); });
    render();
})();
</script>
@endsection
