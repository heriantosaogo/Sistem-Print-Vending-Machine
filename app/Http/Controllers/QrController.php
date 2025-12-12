<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QrSession;

class QrController extends Controller
{
    // Tampilkan QR untuk host (men-generate session baru)
    public function show()
    {
        $session = QrSession::generate();

        $url = route('qr.scan', ['token' => $session->token]);

        return view('qr', [
            'url' => $url,
            'token' => $session->token,
        ]);
    }

    // Halaman yang diakses setelah scan (mobile)
    public function mobileForm(Request $request)
    {
        $token = $request->get('token');

        // middleware might not be applied, so double-check validity
        $session = QrSession::where('token', $token)->first();

        if (!$session || !$session->isValid()) {
            abort(403, 'QR session tidak valid atau kadaluarsa.');
        }

        return view('mobile_upload', ['token' => $token]);
    }

    // Terima upload dari mobile (menggunakan token)
    public function mobileStore(Request $request)
    {
        $token = $request->get('token');

        $session = QrSession::where('token', $token)->first();

        if (!$session || !$session->isValid()) {
            abort(403, 'QR session tidak valid atau kadaluarsa.');
        }

        $request->validate([
            'files' => 'required',
            'files.*' => 'required|file|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ]);

        $uploadDir = storage_path('app/public/temp_uploads');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filesInfo = [];

        foreach ($request->file('files') as $file) {
            $storedName = $file->hashName();
            $storedPath = $file->storeAs('temp_uploads', $storedName, 'public');
            $filesInfo[] = [
                'stored_name' => $storedName,
                'stored_path' => $storedPath,
                'original_name' => $file->getClientOriginalName(),
            ];
        }

        // Simpan metadata pada QrSession dan tandai sebagai dipakai
        $session->update(['metadata' => ['files' => $filesInfo]]);
        $session->markUsed();

        return view('mobile_upload_success');
    }

    // Endpoint JSON untuk memeriksa status session (dipoll oleh host)
    public function status(Request $request)
    {
        $token = $request->get('token');

        $session = QrSession::where('token', $token)->first();

        if (!$session) {
            return response()->json(['ok' => false, 'message' => 'not_found'], 404);
        }

        return response()->json([
            'ok' => true,
            'is_used' => (bool) $session->is_used,
            'metadata' => $session->metadata,
            'expires_at' => $session->expires_at,
        ]);
    }
}
