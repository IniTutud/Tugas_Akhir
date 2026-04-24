<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Absensi</title>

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
                transform: scale(0.88);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes progress {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }

        .animate-up {
            animation: slideUp 0.65s ease both;
        }

        .animate-pop {
            animation: popIn 0.55s ease both;
        }

        .timer-bar {
            animation: progress 2s linear forwards;
        }
    </style>
</head>

<body class="min-h-screen text-slate-800">

    <div class="min-h-screen flex items-center justify-center px-6 py-8">

        <div class="w-full max-w-3xl bg-white rounded-[34px] p-8 soft-shadow animate-up relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#6D5BD0] via-[#ff9100] to-[#E85398]"></div>

            <div class="text-center">
                @if($log->status === 'Hadir')
                    <div class="w-28 h-28 rounded-[34px] bg-green-100 text-green-600 flex items-center justify-center text-5xl mx-auto mb-6 animate-pop">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <h1 class="text-3xl font-black text-slate-900 mb-2">
                        Absensi Berhasil
                    </h1>

                    <p class="text-sm text-slate-400 mb-7">
                        Wajah sesuai dengan database. Kehadiran berhasil disimpan.
                    </p>
                @else
                    <div class="w-28 h-28 rounded-[34px] bg-red-100 text-red-600 flex items-center justify-center text-5xl mx-auto mb-6 animate-pop">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>

                    <h1 class="text-3xl font-black text-slate-900 mb-2">
                        Absensi Ditolak
                    </h1>

                    <p class="text-sm text-slate-400 mb-7">
                        Wajah tidak sesuai dengan database. Absensi tidak dihitung sebagai hadir.
                    </p>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-[1fr_220px] gap-6 items-start">
                <div class="bg-[#F8F7FC] rounded-3xl p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-400">
                            <i class="fa-solid fa-user mr-2"></i>
                            Nama
                        </span>
                        <span class="font-bold text-slate-900">{{ $log->student->name }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-400">
                            <i class="fa-solid fa-id-badge mr-2"></i>
                            NIS
                        </span>
                        <span class="font-bold text-slate-900">{{ $log->student->nis }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-400">
                            <i class="fa-solid fa-school mr-2"></i>
                            Kelas
                        </span>
                        <span class="font-bold text-slate-900">
                            {{ $log->student->class_level }} {{ $log->student->major }} {{ $log->student->class_number }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-400">
                            <i class="fa-solid fa-clock mr-2"></i>
                            Waktu
                        </span>
                        <span class="font-bold text-slate-900">
                            {{ $log->attendance_time }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-400">
                            <i class="fa-solid fa-chart-simple mr-2"></i>
                            Score
                        </span>
                        <span class="font-bold text-slate-900">
                            {{ $log->match_score_front ?? '-' }}
                        </span>
                    </div>
                </div>

                <div>
                    @if($log->captured_front)
                        <div class="bg-[#F8F7FC] rounded-3xl p-4">
                            <img 
                                src="{{ asset('storage/' . $log->captured_front) }}"
                                alt="Foto Wajah"
                                class="w-full h-56 object-cover rounded-2xl"
                            >
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-7">
                <p class="text-center text-sm text-slate-400 mb-3">
                    Kembali ke halaman scan dalam 2 detik...
                </p>

                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div class="timer-bar h-full bg-gradient-to-r from-[#6D5BD0] via-[#E85398] to-[#ff9100]"></div>
                </div>
            </div>
        </div>

    </div>

    <script>
        setTimeout(() => {
            window.location.href = "{{ route('attendance.index') }}";
        }, 2000);
    </script>

</body>

</html>