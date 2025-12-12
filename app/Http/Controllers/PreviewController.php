<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PreviewController extends Controller
{
    public function show()
    {
        $files = session('uploaded_files', []);

        if (empty($files)) {
            return redirect()->route('upload')->with('error', 'Silakan upload file terlebih dahulu.');
        }

        return view('preview', ['files' => $files]);
    }


    public function process(Request $request)
    {
        $request->validate([
            'paper_size' => 'required|in:a4,f4',
            'color_mode' => 'required|in:color,bw',
            'copy_count' => 'required|integer|min:1',
        ]);

        session([
            'paper_size' => $request->paper_size,
            'color_mode' => $request->color_mode,
            'copy_count' => (int)$request->copy_count,
        ]);

        return redirect()->route('payment.checkout');
    }
}
