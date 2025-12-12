<!DOCTYPE html>
<html>
<head>
    <title>Scan QR untuk Mulai</title>
</head>
<body style="display:flex; align-items:center; justify-content:center; height:100vh; background:#f3f4f6;">

<div style="text-align:center; padding:40px; background:white; border-radius:16px;">
    <h2>Scan QR untuk Memulai</h2>
    <div style="margin-top:20px;">
        {!! QrCode::size(250)->generate($url) !!}
    </div>
    <p style="margin-top:20px; color:#6b7280;">Token: {{ $token }}</p>
    <div id="status" style="margin-top:18px; color:#16a34a; font-weight:600;"></div>
</div>

<script>
    const token = '{{ $token }}';
    const statusEl = document.getElementById('status');

    async function poll() {
        try {
            const res = await fetch(`{{ route('qr.status') }}?token=${token}`);
            if (!res.ok) return;
            const json = await res.json();
            if (json.ok && json.is_used) {
                statusEl.textContent = 'File diterima.';
                if (json.metadata && json.metadata.files) {
                    const files = json.metadata.files.map(f => f.original_name).join(', ');
                    statusEl.textContent += ' Files: ' + files;
                }
                return; // stop polling
            }
        } catch (e) {
            console.error(e);
        }
        setTimeout(poll, 2500);
    }

    poll();
</script>
</div>

</body>
</html>
