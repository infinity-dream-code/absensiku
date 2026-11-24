@php
    $changeLogs = $changeLogs ?? collect();
@endphp

<style>
    .log-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-top: 24px;
    }
    .log-title {
        font-size: 18px;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .log-title i { color: #667eea; }
    .log-table-wrap { overflow-x: auto; }
    .log-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .log-table th {
        text-align: left;
        padding: 10px 12px;
        background: #f9fafb;
        color: #6b7280;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }
    .log-table td {
        padding: 12px;
        border-bottom: 1px solid #f3f4f6;
        color: #374151;
        vertical-align: top;
    }
    .log-table tr:hover { background: #fafafa; }
    .log-empty {
        text-align: center;
        color: #9ca3af;
        padding: 28px 12px;
    }
    .log-meta {
        color: #6b7280;
        font-size: 12px;
        line-height: 1.5;
    }
    .log-changes {
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 12px;
        white-space: pre-wrap;
        word-break: break-word;
    }
</style>

<div class="log-card">
    <h3 class="log-title"><i class="fas fa-history"></i> Log Perubahan</h3>
    <div class="log-table-wrap">
        <table class="log-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Admin</th>
                    <th>Perubahan</th>
                    <th>IP / Perangkat</th>
                    <th>Lokasi Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($changeLogs as $log)
                    <tr>
                        <td style="white-space:nowrap;">
                            {{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}
                        </td>
                        <td>
                            <div style="font-weight:600;">{{ $log->user_name ?: '-' }}</div>
                            <div class="log-meta">ID: {{ $log->user_id ?: '-' }}</div>
                        </td>
                        <td>
                            <div class="log-changes">{{ $log->changesSummary() }}</div>
                        </td>
                        <td>
                            <div><strong>{{ $log->ip_address ?: '-' }}</strong></div>
                            <div class="log-meta">
                                {{ $log->device ?: '-' }}
                                · {{ $log->browser ?: '-' }}
                                · {{ $log->platform ?: '-' }}
                            </div>
                            @if($log->user_agent)
                                <div class="log-meta" style="margin-top:4px;max-width:280px;">{{ \Illuminate\Support\Str::limit($log->user_agent, 120) }}</div>
                            @endif
                        </td>
                        <td>
                            @if($log->client_latitude !== null && $log->client_longitude !== null)
                                {{ number_format((float) $log->client_latitude, 6, '.', '') }},
                                {{ number_format((float) $log->client_longitude, 6, '.', '') }}
                            @else
                                <span style="color:#9ca3af;">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="log-empty">Belum ada log perubahan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
(function () {
    function attachClientLocation(form) {
        if (!form || form.dataset.locationBound === '1') return;
        form.dataset.locationBound = '1';

        if (!form.querySelector('input[name="client_latitude"]')) {
            var lat = document.createElement('input');
            lat.type = 'hidden';
            lat.name = 'client_latitude';
            form.appendChild(lat);
        }
        if (!form.querySelector('input[name="client_longitude"]')) {
            var lng = document.createElement('input');
            lng.type = 'hidden';
            lng.name = 'client_longitude';
            form.appendChild(lng);
        }

        form.addEventListener('submit', function (event) {
            if (form.dataset.locationReady === '1') {
                form.dataset.locationReady = '0';
                return;
            }

            if (!navigator.geolocation) {
                return;
            }

            event.preventDefault();
            var done = false;
            function finish() {
                if (done) return;
                done = true;
                form.dataset.locationReady = '1';
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            }

            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    form.querySelector('input[name="client_latitude"]').value = pos.coords.latitude;
                    form.querySelector('input[name="client_longitude"]').value = pos.coords.longitude;
                    finish();
                },
                function () { finish(); },
                { enableHighAccuracy: true, timeout: 5000, maximumAge: 60000 }
            );
        });
    }

    document.querySelectorAll('form[action*="settings"], form[action*="location-settings"]').forEach(attachClientLocation);
})();
</script>
