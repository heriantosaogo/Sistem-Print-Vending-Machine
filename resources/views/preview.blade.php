@extends('layouts.app')

@section('title', 'Preview Dokumen')

@section('content')

    <style>
        /* Modern Touchscreen UI */
        .option-btn {
            padding: 16px 22px;
            border-radius: 12px;
            border: none;
            font-size: 18px;
            cursor: pointer;
            flex: 1;
            transition: 0.2s;
            background: #f3f4f6;
        }

        .option-btn.active {
            background: #6366f1;
            color: #fff;
            transform: scale(1.05);
        }

        .counter-btn {
            padding: 12px 18px;
            font-size: 22px;
            background: #e5e7eb;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }

        .counter-btn:hover {
            background: #d1d5db;
        }

        #copy_count {
            width: 80px;
            font-size: 22px;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            border: 2px solid #d1d5db;
        }

        .estimate-box {
            background: #f1f5f9;
            padding: 24px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .estimate-total {
            font-size: 36px;
            font-weight: bold;
            margin-top: 10px;
            color: #16a34a;
        }

        .mini-price-info {
            color: #64748b;
            font-size: 14px;
            margin-top: 6px;
        }

        .file-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 16px;
            border: 1px solid #e2e8f0;
            margin-bottom: 12px;
        }
    </style>


    <div class="card">

        <h2 style="margin-bottom: 10px;">Preview Dokumen</h2>
        <p>Periksa kembali dokumen & pilih pengaturan print.</p>

        {{-- FILE LIST --}}
        @foreach ($files as $file)
            <div class="file-card">
                <strong>{{ $file['original_name'] }}</strong>
                <br>
                <span style="color:#64748b;">{{ $file['pages'] }} halaman</span>
            </div>
        @endforeach

        <form action="{{ route('preview.process') }}" method="POST">
            @csrf

            <script>
                const priceList = {
                    a4: {
                        bw: 500,
                        color: 1500
                    },
                    f4: {
                        bw: 600,
                        color: 2000
                    }
                };
                const totalPages = {{ collect($files)->sum('pages') }};
            </script>

            {{-- MODE PRINT --}}
            <div style="margin-top:25px;">
                <label><strong>Mode Print</strong></label>

                <div style="display:flex; gap:12px; margin-top:12px;">
                    <button type="button" class="option-btn color-btn" data-value="bw">Hitam Putih</button>
                    <button type="button" class="option-btn color-btn" data-value="color">Berwarna</button>
                </div>

                <input type="hidden" name="color_mode" id="color_mode">
                <div class="mini-price-info" id="color_price_info"></div>
            </div>

            {{-- TIPE KERTAS --}}
            <div style="margin-top:25px;">
                <label><strong>Tipe Kertas</strong></label>

                <div style="display:flex; gap:12px; margin-top:12px;">
                    <button type="button" class="option-btn paper-btn" data-value="a4">A4</button>
                    <button type="button" class="option-btn paper-btn" data-value="f4">F4</button>
                </div>

                <input type="hidden" name="paper_size" id="paper_size">
                <div class="mini-price-info" id="paper_price_info"></div>
            </div>


            {{-- JUMLAH COPY --}}
            <div style="margin-top:25px;">
                <label><strong>Jumlah Copy</strong></label>

                <div style="display:flex; align-items:center; gap:16px; margin-top:12px;">
                    <button type="button" id="minus_btn" class="counter-btn">−</button>

                    <input type="text" id="copy_count" name="copy_count" value="1" readonly>

                    <button type="button" id="plus_btn" class="counter-btn">+</button>
                </div>
            </div>

            {{-- ESTIMASI --}}
            <div class="estimate-box" style="margin-top:30px;">
                <div><strong>Estimasi Total Harga</strong></div>
                <div id="estimate" class="estimate-total">Rp 0</div>
                <div class="mini-price-info">* Harga bisa berubah jika setting berubah</div>
            </div>

            {{-- BUTTON --}}
            <div style="margin-top:30px; display:flex; justify-content:flex-end; gap:12px;">
                <a href="{{ route('upload') }}"
                    style="padding:12px 20px; background:#ffffff; border:1px solid #cbd5e1; border-radius:10px; text-decoration:none; color:#475569;">
                    Kembali
                </a>

                <button type="button" id="openConfirm"
                    style="
                            padding:12px 22px;
                            background:#4f46e5;
                            border:none;
                            color:#fff;
                            border-radius:10px;
                            font-size:16px;
                            cursor:pointer;
                            transition:0.2s;
                        "
                    onmouseover="this.style.background='#4338ca'; this.style.boxShadow='0px 3px 10px rgba(0,0,0,0.2)'"
                    onmouseout="this.style.background='#4f46e5'; this.style.boxShadow='none'">
                    Lanjut Pembayaran
                </button>



            </div>

            <!-- POPUP CONFIRMATION -->
            <div id="confirmModal"
                style="
        display:none; 
        position:fixed; 
        inset:0;
        background:rgba(0,0,0,0.45); 
        backdrop-filter:blur(4px);
        z-index:9999; 
        justify-content:center; 
        align-items:center;
    ">

                <div
                    style="
        background:#fff; 
        width: 90%; 
        max-width:420px; 
        padding:24px; 
        border-radius:18px; 
        text-align:center;
        animation:fadeIn .2s ease-out;
    ">
                    <h3 style="font-size:22px; margin-bottom:10px;">Mulai mencetak?</h3>
                    <p style="font-size:14px; color:#6b7280;">Pastikan semua sudah benar</p>

                    <div style="display:flex; justify-content:center; gap:12px; margin-top:24px;">
                        <button type="button" id="noBtn"
                            style="padding:10px 20px; border-radius:10px; border:none;
    background:#e5e7eb; font-size:16px; cursor:pointer; width:120px;">
                            Tidak
                        </button>


                        <button type="button" id="yesBtn"
                            style="padding:10px 20px; border-radius:10px; border:none;
    background:#4f46e5; color:white; font-size:16px; cursor:pointer; width:120px;">
                            Ya
                        </button>

                    </div>
                </div>
            </div>

            <style>
                @keyframes fadeIn {
                    from {
                        opacity: 0;
                        transform: scale(0.95);
                    }

                    to {
                        opacity: 1;
                        transform: scale(1);
                    }
                }
            </style>

        </form>
    </div>


    {{-- ======== SCRIPT LOGIC ======== --}}
    <script>
        let selectedPaper = null;
        let selectedColor = null;

        const paperBtns = document.querySelectorAll(".paper-btn");
        const colorBtns = document.querySelectorAll(".color-btn");

        const paperInput = document.getElementById("paper_size");
        const colorInput = document.getElementById("color_mode");

        const paperInfo = document.getElementById("paper_price_info");
        const colorInfo = document.getElementById("color_price_info");

        const estimateEl = document.getElementById("estimate");
        const copyInput = document.getElementById("copy_count");

        // BUTTON SELECTOR HANDLER
        function activate(btnGroup, target, inputField) {
            btnGroup.forEach(b => b.classList.remove("active"));
            target.classList.add("active");
            inputField.value = target.dataset.value;
        }

        // PAPER CHOOSE
        paperBtns.forEach(btn => {
            btn.onclick = () => {
                activate(paperBtns, btn, paperInput);
                selectedPaper = btn.dataset.value;
                updateInfo();
                calculate();
            };
        });

        // COLOR CHOOSE
        colorBtns.forEach(btn => {
            btn.onclick = () => {
                activate(colorBtns, btn, colorInput);
                selectedColor = btn.dataset.value;
                updateInfo();
                calculate();
            };
        });

        // COPY BUTTONS
        document.getElementById("minus_btn").onclick = () => {
            let x = parseInt(copyInput.value);
            if (x > 1) copyInput.value = x - 1;
            calculate();
        };

        document.getElementById("plus_btn").onclick = () => {
            copyInput.value = parseInt(copyInput.value) + 1;
            calculate();
        };

        // UPDATE HARGA INFO
        function updateInfo() {
            if (selectedPaper && selectedColor) {
                const price = priceList[selectedPaper][selectedColor];
                paperInfo.innerHTML = "Harga per halaman: Rp " + price.toLocaleString();
            }
        }

        // HITUNG ESTIMASI
        function calculate() {
            if (!selectedPaper || !selectedColor) {
                estimateEl.innerHTML = "Rp 0";
                return;
            }

            const price = priceList[selectedPaper][selectedColor];
            const copies = parseInt(copyInput.value);
            const total = price * totalPages * copies;

            estimateEl.innerHTML = "Rp " + total.toLocaleString();
        }
        // ================= POPUP CONFIRMATION =================
        const confirmModal = document.getElementById("confirmModal");
        const openConfirm = document.getElementById("openConfirm");
        const noBtn = document.getElementById("noBtn");
        const yesBtn = document.getElementById("yesBtn");

        // Buka popup
        openConfirm.onclick = (e) => {
            e.preventDefault(); // cegah submit default
            confirmModal.style.display = "flex";
        };

        // Tutup popup
        noBtn.onclick = (e) => {
            e.preventDefault(); // cegah refresh
            confirmModal.style.display = "none";
        };

        // Lanjut submit
        yesBtn.onclick = (e) => {
            e.preventDefault();
            document.querySelector("form").submit();
        };
    </script>

@endsection
