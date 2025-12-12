<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upload via QR</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; display:flex; align-items:center; justify-content:center; height:100vh; background:#f8fafc;">
    <div style="background:#fff; padding:24px; border-radius:12px; width:100%; max-width:420px; text-align:center; box-shadow:0 6px 18px rgba(0,0,0,0.06);">
        <h2>Upload File</h2>
        <p>Unggah file Anda. File akan dikirimkan ke mesin yang menampilkan QR ini.</p>

        <form action="{{ route('qr.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div style="margin:16px 0;">
                <input type="file" name="files[]" accept=".pdf,.doc,.docx" multiple required>
            </div>

            <div style="display:flex; gap:8px; justify-content:center;">
                <button type="submit" style="padding:10px 18px; background:#2563eb; color:#fff; border:none; border-radius:8px;">Kirim</button>
            </div>
        </form>
    </div>
</body>
</html>
