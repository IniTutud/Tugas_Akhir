<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa Ditemukan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-8 text-center">
        <div class="mb-6">
            <div class="mx-auto w-24 h-24 bg-green-100 text-green-600 flex items-center justify-center rounded-full text-4xl font-bold">
                ✓
            </div>
        </div>

        <h1 class="text-2xl font-bold text-slate-800 mb-2">
            ID Card Terdaftar
        </h1>

        <p class="text-slate-500 mb-6">
            Data siswa berhasil ditemukan.
        </p>

        <div class="bg-slate-50 rounded-xl p-5 text-left space-y-3">
            <p>
                <span class="font-semibold">Nama:</span>
                {{ $student->name }}
            </p>

            <p>
                <span class="font-semibold">NIS:</span>
                {{ $student->nis }}
            </p>

            <p>
                <span class="font-semibold">Kelas:</span>
                {{ $student->class_level }} {{ $student->major }} {{ $student->class_number }}
            </p>

            <p>
                <span class="font-semibold">RFID UID:</span>
                {{ $student->rfid_uid }}
            </p>
        </div>

        <div class="mt-6">
            <a 
                href="{{ route('attendance.index') }}"
                class="inline-block bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-700"
            >
                Kembali
            </a>
        </div>
    </div>

</body>
</html>