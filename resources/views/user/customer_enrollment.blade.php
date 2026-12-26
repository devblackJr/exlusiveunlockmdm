{{-- resources/views/user/customer_enrollment.blade.php --}}
@extends('layouts.app')

@section('title', 'Device Enrollment')

@push('head')
<style>
.en{max-width:1040px;margin:0 auto}
.en-grid{display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:16px;align-items:start;margin-bottom:16px}
.en-check{display:flex;align-items:center;gap:8px;margin-bottom:16px}
.en-full{width:100%}
.en-qrbox{position:relative;max-width:220px;aspect-ratio:1;margin:0 auto;overflow:hidden;background:#fff;border:1px solid var(--border-color);border-radius:var(--radius-lg)}
.en-qrbox canvas{display:block;width:100%;height:100%;image-rendering:pixelated;filter:blur(13px);transition:filter .3s}
.en-qrbox.on canvas{filter:none}
.en-lock{position:absolute;inset:0;display:grid;place-items:center;background:rgba(15,18,28,.45);color:#fff;font-weight:700}
.en-qrbox.on .en-lock{display:none}
.en-code{display:block;margin:14px 0 2px;text-align:center;font-size:20px;font-weight:700;letter-spacing:1px}
.en-center{text-align:center}
.en-state{margin-top:12px;text-align:center}
.en-acts{display:flex;flex-wrap:wrap;gap:6px;justify-content:center;margin-top:12px}
.en-table{overflow-x:auto}
.en-table table{width:100%;border-collapse:collapse;min-width:640px}
.en-table th,.en-table td{padding:10px 20px;text-align:start;white-space:nowrap;border-bottom:1px solid var(--border-color-light)}
.en-modal{position:fixed;inset:0;z-index:100;display:grid;place-items:center;padding:16px;background:rgba(0,0,0,.72)}
.en-modal>div{width:100%;max-width:400px;padding:20px;text-align:center;background:#fff;color:#111827;border-radius:16px}
.en-modal img{display:block;width:100%;margin:10px 0;image-rendering:pixelated}
.en-modal .btn{background:#fff;color:#111827}
@media (max-width:860px){.en-grid{grid-template-columns:1fr}}
@media print{
body *{visibility:hidden}
#en-card,#en-card *{visibility:visible}
#en-card{position:absolute;inset:0;background:#fff;color:#000;border:0}
.en-qrbox canvas{filter:none!important}
.en-lock,.en-acts{display:none!important}
}
</style>
@endpush

@section('content')
<div class="en">
    <div class="page-head">
        <div>
            <h1>Device Enrollment</h1>
            <p>Generate a QR and a 12-character code to enroll an Android device.</p>
        </div>
        <span class="chip">
            Credits:&nbsp;<b id="en-balance">{{ number_format($balance, 2) }}</b>
            &nbsp;/ Cost: {{ $cost }}
        </span>
    </div>

    <div class="alert alert-bad" id="en-error" role="alert" hidden></div>

    <div class="en-grid">
        <section class="panel">
            <div class="panel-h">
                <h2>Configuration</h2>
            </div>

            <form class="panel-b" id="en-form">
                <div class="field">
                    <label class="lbl" for="en-config">Saved configuration</label>

                    <select class="input" id="en-config" name="configuration_id" required>
                        <option value="">Select an Android configuration</option>

                        @foreach($configurations as $c)
                            <option value="{{ $c['id'] }}">
                                {{ $c['name'] }}
                            </option>
                        @endforeach
                    </select>

                    @if($configurations->isEmpty())
                        <div class="hint" style="color:#dc2626">
                            No Android configurations found.
                            Create an Android configuration before enrolling a device.
                        </div>
                    @endif
                </div>

                <div class="field">
                    <label class="lbl" for="en-imei">IMEI</label>
                    <input
                        class="input mono"
                        id="en-imei"
                        inputmode="numeric"
                        maxlength="15"
                        pattern="[0-9]{15}"
                        autocomplete="off"
                        required
                    >
                    <div class="hint">15 digits. Dial *#06# on the device to see it.</div>
                </div>

                <div class="field">
                    <label class="lbl">Wi-Fi (opcional)</label>

                    <label class="en-check">
                        <input type="checkbox" id="en-wifi-enabled">
                        Incluir Wi-Fi en el QR
                    </label>

                    <div id="en-wifi-fields" hidden>
                        <div class="field">
                            <label class="lbl" for="en-wifi-ssid">SSID</label>
                            <input class="input" id="en-wifi-ssid" maxlength="32" autocomplete="off">
                        </div>

                        <div class="field">
                            <label class="lbl" for="en-wifi-security">Seguridad</label>
                            <select class="input" id="en-wifi-security">
                                <option value="WPA">WPA/WPA2</option>
                                <option value="WEP">WEP</option>
                                <option value="NONE">Abierta</option>
                            </select>
                        </div>

                        <div class="field">
                            <label class="lbl" for="en-wifi-password">Contraseña</label>
                            <input class="input" id="en-wifi-password" type="password" autocomplete="off">
                        </div>

                        <label class="en-check">
                            <input type="checkbox" id="en-wifi-hidden">
                            Red oculta
                        </label>
                    </div>
                </div>

                <label class="en-check">
                    <input type="checkbox" id="en-regen">
                    Regenerate (revokes the previous code and charges again)
                </label>

                <button
                    class="btn btn-primary en-full"
                    id="en-submit"
                    type="submit"
                    @disabled($configurations->isEmpty())
                >
                    Generate QR
                </button>
            </form>
        </section>

        <aside class="panel" id="en-card">
            <div class="panel-h">
                <h2>Enrollment QR</h2>
                <span class="tag t-muted" id="en-badge">Locked</span>
            </div>

            <div class="panel-b">
                <div class="en-qrbox" id="en-qrbox">
                    <canvas id="en-canvas" width="240" height="240"></canvas>
                    <div class="en-lock">Locked</div>
                </div>

                <code class="en-code" id="en-code">•••• •••• ••••</code>
                <div class="hint en-center">12-character code</div>

                <div class="en-state" id="en-state" role="status" hidden></div>

                <div class="en-acts" id="en-acts" hidden>
                    <button class="btn btn-sm" type="button" id="en-enlarge">Enlarge</button>
                    <button class="btn btn-sm" type="button" id="en-copy">Copy code</button>
                    <button class="btn btn-sm" type="button" id="en-download">Download</button>
                    <button class="btn btn-sm" type="button" id="en-print">Print</button>
                    <button class="btn btn-sm" type="button" id="en-toggle">Hide</button>
                </div>
            </div>
        </aside>
    </div>

    <section class="panel">
        <div class="panel-h">
            <h2>Recent enrollments</h2>
            <button class="btn btn-sm" id="en-refresh" type="button">Refresh</button>
        </div>

        <div class="en-table">
            <table>
                <thead>
                    <tr>
                        <th>Created</th>
                        <th>Configuration</th>
                        <th>IMEI</th>
                        <th>Status</th>
                        <th>Used</th>
                        <th><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody id="en-rows"></tbody>
            </table>
        </div>
    </section>

    <div class="en-modal" id="en-modal" role="dialog" aria-modal="true" aria-label="Enrollment QR" hidden>
        <div>
            <b>Scan with the Android device</b>
            <img id="en-big" alt="Enrollment QR code">
            <code class="en-code" id="en-bigcode"></code>
            <button class="btn" type="button" id="en-close">Close</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js"></script>

<script>
(function () {
    'use strict';

    var urls = {
        store: @js(route('user.enrollment.store')),
        list: @js(route('user.enrollment.list')),
        show: @js(route('user.enrollment.show', '__ID__'))
    };

    var csrf = @js(csrf_token());
    var rows = @js($enrollments);

    var $ = function (id) {
        return document.getElementById('en-' + id);
    };

    var current = null;
    var code = '';
    var visible = false;

    function showError(message) {
        $('error').textContent = message || '';
        $('error').hidden = !message;
    }

    async function api(url, body) {
        var res = await fetch(url, {
            method: body ? 'POST' : 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: body ? JSON.stringify(body) : undefined
        });

        var json = await res.json().catch(function () {
            return null;
        });

        if (!res.ok) {
            var first = json && json.errors
                ? Object.values(json.errors).flat()[0]
                : null;

            throw new Error(
                first || (json && json.message) || 'Error ' + res.status
            );
        }

        return json;
    }

    function group(value) {
        return value ? value.match(/.{1,4}/g).join(' ') : '';
    }

    function drawQr(text) {
        qrcode.stringToBytes = function (s) {
            return Array.from(new TextEncoder().encode(s));
        };

        var qr = qrcode(0, 'L');
        qr.addData(text);
        qr.make();

        var n = qr.getModuleCount();
        var quiet = 4;
        var scale = 6;

        var canvas = $('canvas');
        var ctx = canvas.getContext('2d');

        canvas.width = canvas.height = (n + quiet * 2) * scale;

        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        ctx.fillStyle = '#000';

        for (var y = 0; y < n; y++) {
            for (var x = 0; x < n; x++) {
                if (qr.isDark(y, x)) {
                    ctx.fillRect(
                        (x + quiet) * scale,
                        (y + quiet) * scale,
                        scale,
                        scale
                    );
                }
            }
        }
    }

    function setVisible(on) {
        visible = on;

        $('qrbox').classList.toggle('on', on);

        $('badge').textContent = on ? 'Ready' : 'Locked';
        $('badge').className = 'tag ' + (on ? 't-ok' : 't-muted');

        $('code').textContent = on
            ? (group(code) || 'No code. Regenerate it.')
            : '•••• •••• ••••';

        $('toggle').textContent = on ? 'Hide' : 'Show';

        ['enlarge', 'download', 'print'].forEach(function (id) {
            $(id).hidden = !on;
        });
    }

    function setState(status) {
        var states = {
            active: ['Waiting for device…', 't-warn'],
            used: ['Device enrolled', 't-ok'],
            revoked: ['Revoked. Generate a new QR.', 't-bad']
        };

        var s = states[status] || [status, 't-muted'];

        $('state').textContent = s[0];
        $('state').className = 'en-state ' + s[1];
        $('state').hidden = false;
    }

    function showResult(r) {
        if (!r.qr_text) {
            throw new Error('The server did not return a QR code.');
        }

        drawQr(r.qr_text);

        current = r.id;
        code = r.code || '';

        $('acts').hidden = false;
        $('copy').hidden = !code;
        $('copy').textContent = 'Copy code';

        setVisible(true);
        setState('active');
    }

    function date(iso) {
        return iso
            ? new Date(iso).toLocaleString('en-US', {
                dateStyle: 'medium',
                timeStyle: 'short'
            })
            : '—';
    }

    function render() {
        var tbody = $('rows');
        tbody.textContent = '';

        if (!rows.length) {
            var empty = tbody.insertRow().insertCell();
            empty.colSpan = 6;
            empty.textContent = 'No enrollments yet.';
            return;
        }

        rows.slice(0, 20).forEach(function (r) {
            var tr = tbody.insertRow();

            [
                date(r.created_at),
                r.configuration,
                r.imei,
                r.status,
                date(r.used_at)
            ].forEach(function (value) {
                tr.insertCell().textContent = value;
            });

            var cell = tr.insertCell();

            if (r.status !== 'active') return;

            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-sm';
            button.textContent = 'View QR';

            button.addEventListener('click', async function () {
                showError('');

                try {
                    showResult(
                        await api(urls.show.replace('__ID__', r.id))
                    );
                } catch (e) {
                    showError(e.message);
                }
            });

            cell.appendChild(button);
        });
    }

    async function refresh(silent) {
        try {
            rows = await api(urls.list);
            render();

            var row = rows.find(function (r) {
                return String(r.id) === String(current);
            });

            if (row) {
                setState(row.status);
            }
        } catch (e) {
            if (!silent) showError(e.message);
        }
    }

    $('wifi-enabled').addEventListener('change', function () {
        $('wifi-fields').hidden = !this.checked;
    });

    $('form').addEventListener('submit', async function (event) {
        event.preventDefault();

        showError('');

        var configurationId = $('config').value;
        var imei = $('imei').value.trim();
        var regenerate = $('regen').checked;

        if (!configurationId || !/^[1-9]\d*$/.test(configurationId)) {
            showError('Please select a valid Android configuration.');
            $('config').focus();
            return;
        }

        if (!/^\d{15}$/.test(imei)) {
            showError('Please enter a valid 15-digit IMEI.');
            $('imei').focus();
            return;
        }

        var wifi = null;
        if ($('wifi-enabled').checked) {
            var ssid = $('wifi-ssid').value.trim();
            if (!ssid) {
                showError('Enter the Wi-Fi SSID or disable the Wi-Fi option.');
                $('wifi-ssid').focus();
                return;
            }
            wifi = {
                ssid: ssid,
                security_type: $('wifi-security').value,
                password: $('wifi-password').value || null,
                hidden: $('wifi-hidden').checked
            };
        }

        if (
            regenerate &&
            !confirm(
                'This revokes the previous code and charges credits again. Continue?'
            )
        ) {
            return;
        }

        $('submit').disabled = true;
        $('submit').textContent = 'Processing…';

        try {
            var r = await api(urls.store, {
                configuration_id: Number(configurationId),
                imei: imei,
                regenerate: regenerate,
                wifi: wifi
            });

            showResult(r);

            if (typeof r.balance !== 'undefined') {
                $('balance').textContent = Number(r.balance).toFixed(2);
            }

            $('regen').checked = false;

            await refresh(true);

        } catch (e) {
            showError(e.message);
        } finally {
            $('submit').disabled = false;
            $('submit').textContent = 'Generate QR';
        }
    });

    $('copy').addEventListener('click', async function () {
        try {
            await navigator.clipboard.writeText(code);
            $('copy').textContent = 'Copied';
        } catch (e) {
            showError('Could not copy. Select the code and copy it manually.');
        }
    });

    $('download').addEventListener('click', function () {
        var a = document.createElement('a');
        a.download = 'enroll-qr.png';
        a.href = $('canvas').toDataURL('image/png');
        a.click();
    });

    $('enlarge').addEventListener('click', function () {
        $('big').src = $('canvas').toDataURL('image/png');
        $('bigcode').textContent = group(code);
        $('modal').hidden = false;
        $('close').focus();
    });

    function closeModal() {
        $('modal').hidden = true;
    }

    $('close').addEventListener('click', closeModal);

    $('modal').addEventListener('click', function (e) {
        if (e.target === $('modal')) closeModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal();
    });

    $('print').addEventListener('click', function () {
        window.print();
    });

    $('toggle').addEventListener('click', function () {
        setVisible(!visible);
    });

    $('refresh').addEventListener('click', function () {
        refresh();
    });

    setInterval(function () {
        var row = rows.find(function (r) {
            return String(r.id) === String(current);
        });

        if (
            current &&
            !document.hidden &&
            (!row || row.status === 'active')
        ) {
            refresh(true);
        }
    }, 5000);

    render();

})();
</script>
@endsection