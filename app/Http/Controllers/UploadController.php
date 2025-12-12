<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;

class UploadController extends Controller
{
    // Halaman upload
    public function upload()
    {
        return view('upload', [
            'token' => request()->get('token'),
            'session' => request()->get('qr_session'),
        ]);
    }

    // Proses upload file
    public function store(Request $request)
    {
        $request->validate([
            'files' => 'required',
            'files.*' => [
                'required',
                'file',
                'mimetypes:application/pdf,application/octet-stream,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ]
        ]);

        // Pastikan folder ada (public disk)
        $uploadDir = storage_path('app/public/temp_uploads');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filesInfo = [];

        foreach ($request->file('files') as $file) {

            // Nama file random
            $storedName = $file->hashName();

            // Simpan di disk PUBLIC
            $storedPath = $file->storeAs(
                'temp_uploads',
                $storedName,
                'public' // PENTING UNTUK WINDOWS
            );

            // Path absolut file di Windows
            $fullPath = storage_path('app/public/' . $storedPath);

            // Hitung halaman
            $pageCount = $this->countPages(
                $fullPath,
                strtolower($file->getClientOriginalExtension())
            );

            // Simpan ke session
            $filesInfo[] = [
                'stored_name'   => $storedName,
                'stored_path'   => $storedPath,
                'original_name' => $file->getClientOriginalName(),
                'pages'         => $pageCount,
            ];
        }

        session(['uploaded_files' => $filesInfo]);

        return redirect()->route('preview');
    }

    /**
     * Hitung jumlah halaman PDF atau DOC/DOCX (Windows Compatible)
     */
    private function countPages($filePath, $extension)
    {
        $parser = new Parser();
        $pageCount = 1;

        // PDF langsung hitung
        if ($extension === 'pdf' && file_exists($filePath)) {
            try {
                $pdf = $parser->parseFile($filePath);
                return count($pdf->getPages());
            } catch (\Exception $e) {
                return 1;
            }
        }

        // DOC / DOCX → Convert ke PDF dulu
        if (in_array($extension, ['doc', 'docx'])) {

            $outputDir = dirname($filePath);
            $convertedPdf = $outputDir . '/' . uniqid() . '.pdf';

            // Path default LibreOffice di Windows
            $soffice = '"C:\\Program Files\\LibreOffice\\program\\soffice.exe"';

            $cmd = $soffice
                . ' --headless --convert-to pdf --outdir '
                . escapeshellarg($outputDir)
                . ' '
                . escapeshellarg($filePath);

            exec($cmd);

            // LibreOffice biasanya menghasilkan nama sama dengan .pdf
            $autoPdf = $outputDir . '/' . pathinfo($filePath, PATHINFO_FILENAME) . '.pdf';

            if (file_exists($autoPdf)) {
                $convertedPdf = $autoPdf;
            }

            if (file_exists($convertedPdf)) {
                try {
                    $pdf = $parser->parseFile($convertedPdf);
                    return count($pdf->getPages());
                } catch (\Exception $e) {
                    return 1;
                }
            }
        }

        return $pageCount;
    }
}
