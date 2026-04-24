<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi RFID Wajah</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link 
        rel="stylesheet" 
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <style>
        * {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        body {
            background:
                radial-gradient(circle at top left, rgba(255, 145, 0, 0.12), transparent 32%),
                radial-gradient(circle at top right, rgba(109, 91, 208, 0.14), transparent 35%),
                #f7f6fb;
        }

        .soft-shadow {
            box-shadow: 0 18px 45px rgba(27, 20, 80, 0.07);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(28px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: scale(0.92);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes floatY {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        @keyframes pulseRing {
            0% {
                box-shadow: 0 0 0 0 rgba(109, 91, 208, 0.28);
            }

            70% {
                box-shadow: 0 0 0 24px rgba(109, 91, 208, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(109, 91, 208, 0);
            }
        }

        @keyframes scanLine {
            0% {
                transform: translateY(-120%);
            }

            100% {
                transform: translateY(360%);
            }
        }

        .animate-up {
            animation: slideUp 0.65s ease both;
        }

        .animate-pop {
            animation: popIn 0.55s ease both;
        }

        .float-icon {
            animation: floatY 3s ease-in-out infinite;
        }

        .pulse-card {
            animation: pulseRing 2.2s ease infinite;
        }

        .scan-line {
            animation: scanLine 2.2s linear infinite;
        }

        .hover-lift {
            transition: all 0.28s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px) scale(1.01);
            box-shadow: 0 24px 60px rgba(27, 20, 80, 0.12);
        }

        input:focus {
            outline: none;
            border-color: #6D5BD0 !important;
            box-shadow: 0 0 0 4px rgba(109, 91, 208, 0.12);
        }
    </style>
</head>

<body class="min-h-screen text-slate-800 overflow-hidden">

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

        {{-- LEFT SECTION --}}
        <section class="hidden lg:flex flex-col justify-between px-12 py-10">
            <div class="flex items-center gap-3 animate-pop">
                <div class="w-12 h-16 text-white flex items-center justify-center soft-shadow">
                    <img class="w-full h-full object-cover" src="{{ asset('assets/image/logo.png') }}" alt="Logo">
                </div>

                <div>
                    <h1 class="text-lg font-black text-slate-900">Absensi Murid</h1>
                    <p class="text-xs text-slate-400">RFID Face System</p>
                </div>
            </div>

            <div class="animate-up">
                <p class="text-sm font-semibold text-[#6D5BD0] mb-3">
                    Sistem Absensi SMKN 1 Surabaya
                </p>

                <h2 class="text-5xl font-black text-slate-900 leading-tight max-w-xl">
                    Itu Rambutnya, besok dipotong
                </h2>

                <p class="text-slate-500 mt-5 max-w-md text-sm leading-relaxed">
                    Tempelkan kartu RFID ke reader. Sistem akan membuka kamera secara otomatis dan memvalidasi wajah siswa.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-4 animate-up">
                <div class="bg-white rounded-3xl px-5 py-5 soft-shadow hover-lift">
                    <i class="fa-solid fa-id-card text-[#6D5BD0] text-xl mb-4"></i>
                    <p class="text-xs text-slate-400">Step 01</p>
                    <h3 class="font-bold text-sm text-slate-800 mt-1">Scan RFID</h3>
                </div>

                <div class="bg-white rounded-3xl px-5 py-5 soft-shadow hover-lift">
                    <i class="fa-solid fa-camera text-[#ff9100] text-xl mb-4"></i>
                    <p class="text-xs text-slate-400">Step 02</p>
                    <h3 class="font-bold text-sm text-slate-800 mt-1">Face Capture</h3>
                </div>

                <div class="bg-white rounded-3xl px-5 py-5 soft-shadow hover-lift">
                    <i class="fa-solid fa-circle-check text-green-500 text-xl mb-4"></i>
                    <p class="text-xs text-slate-400">Step 03</p>
                    <h3 class="font-bold text-sm text-slate-800 mt-1">Verified</h3>
                </div>
            </div>
        </section>

        {{-- RIGHT SECTION --}}
        <section class="flex items-center justify-center px-6 py-10">
            <div class="w-full max-w-lg animate-up">
                <div class="bg-white rounded-[34px] p-8 soft-shadow hover-lift relative overflow-hidden">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#6D5BD0] via-[#ff9100] to-[#E85398]"></div>

                    <div class="text-center">
                        <div class="w-28 h-28 mx-auto rounded-[32px] bg-[#F4F0FF] text-[#6D5BD0] flex items-center justify-center text-5xl mb-6 pulse-card">
                            <i class="fa-solid fa-id-card-clip float-icon"></i>
                        </div>

                        <h1 class="text-3xl font-black text-slate-900 mb-2">
                            Tempelkan ID Card
                        </h1>

                        <p class="text-sm text-slate-400 mb-7">
                            Sistem akan membaca UID kartu secara otomatis.
                        </p>
                    </div>

                    @if(session('error'))
                        <div class="mb-6 bg-red-100 text-red-700 px-5 py-4 rounded-2xl text-sm">
                            <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="relative bg-[#F8F7FC] rounded-3xl border border-slate-100 p-5 mb-6 overflow-hidden">
                        <div class="scan-line absolute left-0 right-0 h-1 bg-[#6D5BD0]/50"></div>

                        <div class="flex items-center gap-4 relative z-10">
                            <div class="w-12 h-12 rounded-2xl bg-white text-[#ff9100] flex items-center justify-center soft-shadow">
                                <i class="fa-solid fa-wifi"></i>
                            </div>

                            <div>
                                <p class="text-sm font-bold text-slate-800">Menunggu scan kartu...</p>
                                <p class="text-xs text-slate-400">Pastikan input tetap aktif</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('attendance.check-rfid') }}" method="POST" id="rfidForm">
                        @csrf

                        <input 
                            type="text"
                            name="rfid_uid"
                            id="rfid_uid"
                            autofocus
                            autocomplete="off"
                            class="w-full bg-[#F8F7FC] border border-slate-200 rounded-2xl px-5 py-4 text-center text-2xl font-bold tracking-widest text-slate-800"
                            placeholder="SCAN RFID"
                        >
                    </form>

                    <p class="text-xs text-slate-400 text-center mt-5">
                        Tidak perlu klik tombol apa pun.
                    </p>
                </div>

                
        </section>
    </div>

    <script>
        const input = document.getElementById('rfid_uid');
        const form = document.getElementById('rfidForm');

        let submitTimer = null;
        let submitted = false;

        function focusInput() {
            if (!submitted) {
                input.focus();
            }
        }

        input.addEventListener('input', function () {
            clearTimeout(submitTimer);

            if (input.value.trim().length >= 3 && !submitted) {
                submitTimer = setTimeout(() => {
                    submitted = true;
                    form.submit();
                }, 350);
            }
        });

        input.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();

                if (input.value.trim() !== '' && !submitted) {
                    submitted = true;
                    form.submit();
                }
            }
        });

        window.addEventListener('click', focusInput);
        setInterval(focusInput, 1000);

        focusInput();
    </script>

</body>

</html>