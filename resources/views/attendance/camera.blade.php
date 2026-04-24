<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamera Absensi</title>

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

        @keyframes pulseRing {
            0% {
                box-shadow: 0 0 0 0 rgba(109, 91, 208, 0.30);
            }

            70% {
                box-shadow: 0 0 0 22px rgba(109, 91, 208, 0);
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
                transform: translateY(550%);
            }
        }

        .animate-up {
            animation: slideUp 0.65s ease both;
        }

        .pulse-frame {
            animation: pulseRing 2.2s ease infinite;
        }

        .scan-line {
            animation: scanLine 2.4s linear infinite;
        }

        .hover-lift {
            transition: all 0.28s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px) scale(1.005);
            box-shadow: 0 24px 60px rgba(27, 20, 80, 0.12);
        }
    </style>
</head>

<body class="min-h-screen text-slate-800">

    <div class="min-h-screen flex items-center justify-center px-6 py-8">

        <div class="w-full max-w-6xl animate-up">
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-7 items-stretch">

                {{-- CAMERA --}}
                <section class="bg-white rounded-[34px] p-7 soft-shadow hover-lift relative overflow-hidden">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#6D5BD0] via-[#ff9100] to-[#E85398]"></div>

                    <div class="flex items-start justify-between gap-4 mb-6">
                        <div>
                            <p class="text-xs font-semibold text-[#6D5BD0] uppercase tracking-wide mb-2">
                                Face Verification
                            </p>

                            <h1 class="text-3xl font-black text-slate-900">
                                Validasi Wajah
                            </h1>

                            <p class="text-sm text-slate-400 mt-2">
                                Posisikan wajah di tengah frame. Foto akan diambil otomatis.
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-[#F4F0FF] text-[#6D5BD0] flex items-center justify-center text-2xl">
                            <i class="fa-solid fa-camera"></i>
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="mb-5 bg-red-100 text-red-700 px-5 py-4 rounded-2xl text-sm">
                            <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    <div id="statusBox" class="bg-[#F4F0FF] text-[#6D5BD0] rounded-2xl px-5 py-4 mb-5 font-semibold text-sm">
                        <i class="fa-solid fa-spinner fa-spin mr-2"></i>
                        Menyalakan kamera...
                    </div>

                    <div class="w-full bg-slate-100 rounded-full h-3 mb-5 overflow-hidden">
                        <div id="progressBar" class="bg-gradient-to-r from-[#6D5BD0] via-[#E85398] to-[#ff9100] h-3 rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>

                    <div class="relative mx-auto w-full bg-black rounded-[28px] overflow-hidden soft-shadow">
                        <video 
                            id="video" 
                            autoplay 
                            playsinline 
                            class="w-full rounded-[28px]"
                        ></video>

                        <div class="scan-line absolute left-0 right-0 h-1 bg-[#6D5BD0]/60 z-20"></div>

                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="w-72 h-80 border-4 border-[#6D5BD0] rounded-full pulse-frame"></div>
                        </div>

                        <div class="absolute left-5 top-5 bg-white/90 backdrop-blur rounded-2xl px-4 py-2 text-xs font-semibold text-slate-700">
                            <i class="fa-solid fa-circle text-green-500 mr-1"></i>
                            Live Camera
                        </div>
                    </div>

                    <canvas id="captureCanvas" class="hidden"></canvas>
                    <canvas id="analyzeCanvas" class="hidden"></canvas>

                    <form action="{{ route('attendance.capture-attendance') }}" method="POST" id="captureForm">
                        @csrf

                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                        <input type="hidden" name="image_front" id="imageFront">
                    </form>
                </section>

                {{-- STUDENT INFO --}}
                <aside class="bg-white rounded-[34px] p-7 soft-shadow hover-lift relative overflow-hidden">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#ff9100] via-[#E85398] to-[#6D5BD0]"></div>

                    <div class="text-center">
                        <div class="w-24 h-24 rounded-[30px] bg-[#F4F0FF] text-[#6D5BD0] flex items-center justify-center text-4xl mx-auto mb-5">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>

                        <h2 class="text-2xl font-black text-slate-900">
                            {{ $student->name }}
                        </h2>

                        <p class="text-sm text-slate-400 mt-1">
                            {{ $student->nis }}
                        </p>
                    </div>

                    <div class="mt-8 space-y-4">
                        <div class="bg-[#F8F7FC] rounded-2xl px-5 py-4">
                            <p class="text-xs text-slate-400 mb-1">Kelas</p>
                            <p class="font-bold text-slate-800">
                                {{ $student->class_level }} {{ $student->major }} {{ $student->class_number }}
                            </p>
                        </div>

                        <div class="bg-[#F8F7FC] rounded-2xl px-5 py-4">
                            <p class="text-xs text-slate-400 mb-1">RFID UID</p>
                            <p class="font-bold text-slate-800 break-all">
                                {{ $student->rfid_uid }}
                            </p>
                        </div>

                        <div class="bg-[#F8F7FC] rounded-2xl px-5 py-4">
                            <p class="text-xs text-slate-400 mb-1">Status</p>
                            <p class="font-bold text-[#6D5BD0]">
                                <i class="fa-solid fa-camera mr-1"></i>
                                Menunggu wajah jelas
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 bg-[#FFF3E3] text-[#ff9100] rounded-2xl px-5 py-4 text-sm">
                        <i class="fa-solid fa-lightbulb mr-2"></i>
                        Jangan bergerak saat wajah sudah terdeteksi.
                    </div>
                </aside>

            </div>
        </div>

    </div>

    <script>
        const video = document.getElementById('video');
        const captureCanvas = document.getElementById('captureCanvas');
        const analyzeCanvas = document.getElementById('analyzeCanvas');

        const captureForm = document.getElementById('captureForm');
        const imageFront = document.getElementById('imageFront');

        const statusBox = document.getElementById('statusBox');
        const progressBar = document.getElementById('progressBar');

        const FACE_ANALYZE_URL = "{{ rtrim(config('services.face.url'), '/') }}/analyze-frame";

        const MIRROR_FIX = true;
        const ANALYZE_EVERY_MS = 700;
        const REQUIRED_STABLE_FRAMES = 3;

        let stream = null;
        let analyzeTimer = null;
        let checking = false;
        let stableCount = 0;
        let submitted = false;

        async function startCamera() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 640 },
                        height: { ideal: 480 },
                        facingMode: "user"
                    },
                    audio: false
                });

                video.srcObject = stream;

                if (MIRROR_FIX) {
                    video.style.transform = 'scaleX(-1)';
                }

                statusBox.className = 'bg-[#F4F0FF] text-[#6D5BD0] rounded-2xl px-5 py-4 mb-5 font-semibold text-sm';
                statusBox.innerHTML = '<i class="fa-solid fa-camera mr-2"></i>Kamera aktif. Posisikan wajah di tengah frame.';

                video.onloadedmetadata = function () {
                    setTimeout(() => {
                        analyzeTimer = setInterval(checkFrame, ANALYZE_EVERY_MS);
                    }, 1000);
                };

            } catch (error) {
                statusBox.className = 'bg-red-100 text-red-700 rounded-2xl px-5 py-4 mb-5 font-semibold text-sm';
                statusBox.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-2"></i>Kamera tidak dapat diakses.';
                console.error(error);
            }
        }

        function drawVideoToCanvas(canvas, maxWidth = null) {
            let width = video.videoWidth;
            let height = video.videoHeight;

            if (maxWidth && width > maxWidth) {
                const scale = maxWidth / width;
                width = Math.round(width * scale);
                height = Math.round(height * scale);
            }

            canvas.width = width;
            canvas.height = height;

            const context = canvas.getContext('2d');
            context.clearRect(0, 0, width, height);

            if (MIRROR_FIX) {
                context.save();
                context.translate(width, 0);
                context.scale(-1, 1);
                context.drawImage(video, 0, 0, width, height);
                context.restore();
            } else {
                context.drawImage(video, 0, 0, width, height);
            }
        }

        async function checkFrame() {
            if (checking || submitted || video.readyState < 2) {
                return;
            }

            checking = true;

            try {
                drawVideoToCanvas(analyzeCanvas, 480);

                const blob = await new Promise((resolve) => {
                    analyzeCanvas.toBlob(resolve, 'image/jpeg', 0.85);
                });

                if (!blob) {
                    checking = false;
                    return;
                }

                const formData = new FormData();
                formData.append('frame', blob, 'frame.jpg');

                const response = await fetch(FACE_ANALYZE_URL, {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Face service gagal membaca frame.');
                }

                if (data.ready) {
                    stableCount++;

                    statusBox.className = 'bg-green-100 text-green-700 rounded-2xl px-5 py-4 mb-5 font-semibold text-sm';
                    statusBox.innerHTML = '<i class="fa-solid fa-circle-check mr-2"></i>' + data.message;
                } else {
                    stableCount = 0;

                    statusBox.className = 'bg-[#F4F0FF] text-[#6D5BD0] rounded-2xl px-5 py-4 mb-5 font-semibold text-sm';
                    statusBox.innerHTML = '<i class="fa-solid fa-face-smile mr-2"></i>' + data.message;
                }

                const progress = Math.min((stableCount / REQUIRED_STABLE_FRAMES) * 100, 100);
                progressBar.style.width = progress + '%';

                if (stableCount >= REQUIRED_STABLE_FRAMES) {
                    captureAndSubmit();
                }

            } catch (error) {
                stableCount = 0;
                progressBar.style.width = '0%';

                statusBox.className = 'bg-red-100 text-red-700 rounded-2xl px-5 py-4 mb-5 font-semibold text-sm';
                statusBox.innerHTML = '<i class="fa-solid fa-server mr-2"></i>Face service belum aktif. Jalankan Python service.';

                console.error(error);
            } finally {
                checking = false;
            }
        }

        function captureAndSubmit() {
            if (submitted) {
                return;
            }

            submitted = true;

            if (analyzeTimer) {
                clearInterval(analyzeTimer);
            }

            statusBox.className = 'bg-green-100 text-green-700 rounded-2xl px-5 py-4 mb-5 font-semibold text-sm';
            statusBox.innerHTML = '<i class="fa-solid fa-circle-check mr-2"></i>Wajah jelas. Menyimpan absensi...';

            progressBar.style.width = '100%';

            drawVideoToCanvas(captureCanvas);

            const imageData = captureCanvas.toDataURL('image/png');
            imageFront.value = imageData;

            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }

            setTimeout(() => {
                captureForm.submit();
            }, 300);
        }

        startCamera();
    </script>

</body>

</html>