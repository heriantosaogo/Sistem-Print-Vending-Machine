@extends('layouts.app')

@section('title', 'Upload Dokumen')

@section('content')
    <div class="card">

        <h2 style="margin-bottom: 16px;">Upload Dokumen</h2>
        <p>Pilih file PDF atau Word (DOC, DOCX) untuk melanjutkan ke halaman preview.</p>
<input type="hidden" name="token" value="{{ $token }}">

        <form action="{{ route('upload.process') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div id="drop-area"
                style="margin-top:20px; border:2px dashed #cbd5e1; border-radius:12px; padding:24px; text-align:center; cursor:pointer;">

                <div style="font-size:30px; margin-bottom:8px;">📄 Upload File</div>

                <strong>Tarik & lepas file di sini, atau klik untuk memilih.</strong>
                <p id="file-name" style="color:#6b7280; margin-top:8px;">Belum ada file yang dipilih.</p>

                <input type="file" id="file-input" name="files[]" multiple accept=".pdf,.doc,.docx"
                    style="display:none;">
            </div>

            @error('files.*')
                <p style="color:red; margin-top:10px;">{{ $message }}</p>
            @enderror

            <div style="margin-top:24px; display:flex; gap:12px; justify-content:flex-end;">
                <a href="{{ route('home') }}"
                    style="padding:10px 20px; border-radius:8px; background:#fff; border:1px solid #d1d5db; text-decoration:none;">
                    Kembali
                </a>

                <button type="submit"
                    style="padding:10px 20px; border-radius:8px; background:#34d399; border:none; color:#fff; cursor:pointer;">
                    Lanjutkan ke Preview
                </button>
            </div>

        </form>
    </div>

    <script>
        const dropArea = document.getElementById('drop-area');
        const fileInput = document.getElementById('file-input');
        const fileNameText = document.getElementById('file-name');

        dropArea.addEventListener('click', () => {
            fileInput.click();
        });

        dropArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropArea.style.background = "#f3f4f6";
        });

        dropArea.addEventListener('dragleave', () => {
            dropArea.style.background = "transparent";
        });

        dropArea.addEventListener('drop', (e) => {
            e.preventDefault();
            dropArea.style.background = "transparent";

            const files = e.dataTransfer.files;

            if (files.length > 0) {
                let dt = new DataTransfer();
                for (let i = 0; i < files.length; i++) {
                    dt.items.add(files[i]);
                }

                fileInput.files = dt.files;

                fileNameText.textContent =
                    Array.from(dt.files).map(f => f.name).join(", ");
            }
        });

        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                fileNameText.textContent =
                    Array.from(this.files).map(f => f.name).join(", ");
            }
        });
    </script>


@endsection
