<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Admin Absensi' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    {{-- FONT AWESOME --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script>
        (function () {
            if (sessionStorage.getItem('adminSidebarAnimationPlayed') === 'true') {
                document.documentElement.classList.add('sidebar-no-animation');
            }
        })();
    </script>

    <style>
        * {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background:
                radial-gradient(circle at top left, rgba(255, 145, 0, 0.10), transparent 30%),
                radial-gradient(circle at top right, rgba(109, 91, 208, 0.10), transparent 35%),
                #f7f6fb;
        }

        .soft-shadow {
            box-shadow: 0 18px 45px rgba(27, 20, 80, 0.06);
        }

        .soft-shadow:hover {
            box-shadow: 0 24px 60px rgba(27, 20, 80, 0.12);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideLeft {
            from {
                opacity: 0;
                transform: translateX(-24px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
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

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-6px);
            }
        }

        @keyframes shimmer {
            0% {
                left: -120%;
            }

            100% {
                left: 120%;
            }
        }

        @keyframes softPulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(255, 145, 0, 0.24);
            }

            50% {
                box-shadow: 0 0 0 10px rgba(255, 145, 0, 0);
            }
        }

        .animate-sidebar {
            animation: slideLeft 0.65s ease both;
        }

        .animate-content {
            animation: slideUp 0.55s ease both;
        }

        .animate-pop {
            animation: popIn 0.45s ease both;
        }

        .animate-fade {
            animation: fadeIn 0.45s ease both;
        }

        .sidebar-no-animation .animate-sidebar,
        .sidebar-no-animation aside .animate-pop {
            animation: none !important;
        }

        .hover-lift {
            transition: all 0.28s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px) scale(1.015);
        }

        .hover-soft {
            transition: all 0.25s ease;
        }

        .hover-soft:hover {
            transform: translateY(-2px);
        }

        .logo-float {
            animation: floatY 3.4s ease-in-out infinite;
        }

        .sidebar-no-animation .logo-float {
            animation: floatY 3.4s ease-in-out infinite;
        }

        .create-card {
            position: relative;
            overflow: hidden;
            transition: all 0.28s ease;
        }

        .create-card::after {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 80%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.45), transparent);
        }

        .create-card:hover {
            transform: translateY(-5px) scale(1.02);
            background: #ff9100ac;
            box-shadow: 0 18px 35px rgba(255, 145, 0, 0.18);
        }

        .create-card:hover::after {
            animation: shimmer 0.8s ease;
        }

        .create-plus {
            transition: all 0.28s ease;
            animation: softPulse 2.3s ease-in-out infinite;
        }

        .create-card:hover .create-plus {
            width: 2.25rem;
            height: 2.25rem;
            transform: rotate(90deg) scale(1.12);
        }

        .nav-item {
            position: relative;
            overflow: hidden;
            transition: all 0.25s ease;
        }

        .nav-item::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(109, 91, 208, 0.10), rgba(255, 145, 0, 0.07));
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .nav-item:hover::before {
            opacity: 1;
        }

        .nav-item:hover {
            transform: translateX(6px);
        }

        .nav-item span {
            position: relative;
            z-index: 1;
        }

        .nav-icon {
            transition: all 0.25s ease;
        }

        .nav-item:hover .nav-icon {
            transform: scale(1.18) rotate(-5deg);
        }

        .sidebar-card {
            transition: all 0.28s ease;
        }

        .sidebar-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 22px 45px rgba(27, 20, 80, 0.10);
        }

        .sidebar-card-icon {
            transition: all 0.28s ease;
        }

        .sidebar-card:hover .sidebar-card-icon {
            transform: translateY(-4px) scale(1.08);
        }

        .profile-wrap {
            transition: all 0.25s ease;
        }

        .profile-wrap:hover {
            transform: translateY(-2px);
        }

        .profile-img {
            transition: all 0.28s ease;
        }

        .profile-wrap:hover .profile-img {
            transform: scale(1.12) rotate(2deg);
        }

        .profile-text {
            transition: all 0.25s ease;
        }

        .profile-wrap:hover .profile-text {
            transform: translateX(3px);
        }

        .fa-icon {
            width: 20px;
            text-align: center;
            line-height: 1;
        }

        a,
        button,
        input,
        select,
        textarea {
            transition: all 0.25s ease;
        }

        button:hover,
        a:hover {
            filter: brightness(1.02);
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #6D5BD0 !important;
            box-shadow: 0 0 0 4px rgba(109, 91, 208, 0.12);
        }

        img {
            transition: all 0.28s ease;
        }

        .bg-white,
        .page-card,
        table,
        form {
            transition: all 0.28s ease;
        }

        .page-card:hover {
            transform: translateY(-3px);
        }

        .alert-animate {
            animation: slideUp 0.45s ease both;
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body class="min-h-screen text-slate-800 animate-fade">

    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        <aside class="w-[230px] bg-white min-h-screen px-6 py-7 border-r border-slate-100 animate-sidebar">
            <div class="flex items-center gap-3 mb-10 animate-pop">
                <div class="w-9 h-11  flex items-center justify-center text-white font-bold overflow-hidden logo-float">
                    <img class="w-full h-full object-cover" src="{{ asset('assets/image/logo.png') }}" alt="Logo">
                </div>

                <div>
                    <h1 class="text-sm font-bold text-slate-900">Absensi</h1>
                    <p class="text-[11px] text-slate-400">RFID Face System</p>
                </div>
            </div>

            <a href="{{ route('admin.students.create') }}"
                class="create-card bg-[#ff91004a] rounded-2xl px-4 py-6 flex items-center justify-between mb-9">
                <span class="text-xs font-semibold text-slate-700 leading-tight relative z-10">
                    Create<br>New Student
                </span>

                <span
                    class="create-plus w-8 h-8 rounded-full bg-[#ff9100] text-white flex items-center justify-center font-bold relative z-10">
                    <i class="fa-solid fa-plus text-sm"></i>
                </span>
            </a>

            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-item flex items-center gap-3 px-3 py-3 rounded-xl text-sm
                   {{ request()->routeIs('admin.dashboard') ? 'text-[#6D5BD0] font-bold bg-[#F4F0FF]' : 'text-slate-500 hover:bg-slate-50' }}">
                    <span class="nav-icon fa-icon">
                        <i class="fa-solid fa-chart-pie"></i>
                    </span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.students.index') }}"
                    class="nav-item flex items-center gap-3 px-3 py-3 rounded-xl text-sm
                   {{ request()->routeIs('admin.students.*') ? 'text-[#6D5BD0] font-bold bg-[#F4F0FF]' : 'text-slate-500 hover:bg-slate-50' }}">
                    <span class="nav-icon fa-icon">
                        <i class="fa-solid fa-user-graduate"></i>
                    </span>
                    <span>Students</span>
                </a>

                <a href="{{ route('admin.logs.index') }}"
                    class="nav-item flex items-center gap-3 px-3 py-3 rounded-xl text-sm
                   {{ request()->routeIs('admin.logs.*') ? 'text-[#6D5BD0] font-bold bg-[#F4F0FF]' : 'text-slate-500 hover:bg-slate-50' }}">
                    <span class="nav-icon fa-icon">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </span>
                    <span>Logs</span>
                </a>

                <a href="{{ route('attendance.index') }}"
                    class="nav-item flex items-center gap-3 px-3 py-3 rounded-xl text-sm text-slate-500 hover:bg-slate-50">
                    <span class="nav-icon fa-icon">
                        <i class="fa-solid fa-camera-retro"></i>
                    </span>
                    <span>Attendance</span>
                </a>
            </nav>

            <div class="sidebar-card mt-12 bg-[#F5F2FF] rounded-3xl px-4 py-5 text-center soft-shadow">
                <div class="w-full h-24 bg-white rounded-2xl flex items-center justify-center mb-4 overflow-hidden">
                    <span class="sidebar-card-icon text-5xl text-[#6D5BD0]">
                        <i class="fa-solid fa-desktop"></i>
                    </span>
                </div>

                <a href="{{ route('attendance.index') }}"
                    class="block bg-[#6D5BD0] text-white text-xs font-semibold py-2.5 rounded-xl hover:scale-[1.03] hover:bg-[#5A46C9]">
                    <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i>
                    Open Attendance
                </a>
            </div>
        </aside>

        {{-- CONTENT --}}
        <main class="flex-1 px-9 py-7">

            {{-- TOPBAR --}}
            <div class="flex items-start justify-between mb-8 animate-content">
                <div>
                    <h2 class="text-[22px] font-bold text-slate-900 leading-none">
                        @yield('page_title', 'Dashboard')
                    </h2>

                    <p class="text-xs text-slate-400 mt-2">
                        <i class="fa-regular fa-calendar-days mr-1"></i>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </p>
                </div>

                <div class="flex items-center gap-5">

                    <div class="profile-wrap flex items-center gap-3 cursor-pointer">
                        <div
                            class="w-9 h-9 overflow-hidden rounded-full ring-2 ring-transparent hover:ring-[#6D5BD0]/30">
                            <img class="profile-img w-full h-full object-cover rounded-full"
                                src="{{ asset('assets/image/admin.jpg') }}" alt="Admin Illustration">
                        </div>

                        <div class="profile-text">
                            <p class="text-sm font-semibold text-slate-700 leading-tight">
                                Admin
                            </p>
                            <p class="text-[11px] text-slate-400">
                                Online
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div
                    class="mb-5 bg-green-100 text-green-700 px-5 py-4 rounded-2xl text-sm alert-animate soft-shadow hover-lift">
                    <i class="fa-solid fa-circle-check mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div
                    class="mb-5 bg-red-100 text-red-700 px-5 py-4 rounded-2xl text-sm alert-animate soft-shadow hover-lift">
                    <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            <div class="animate-content">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            sessionStorage.setItem('adminSidebarAnimationPlayed', 'true');
        });
    </script>

</body>

</html>