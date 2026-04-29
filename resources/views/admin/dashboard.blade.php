@extends('admin.layout')

@section('page_title', 'Dashboard')

@section('content')

    {{-- HERO --}}
    <section class="bg-[#E9DDFC] rounded-2xl px-9 py-7 mb-7 flex items-center justify-between overflow-hidden soft-shadow hover-lift">
        <div>
            <h1 class="text-4xl font-black text-slate-900 mb-2">
                Hola, Fineshyt
            </h1>

            <p class="text-sm text-slate-600">
                Lihatlah betapa Rajinnya murid murid SMKN 1 Surabaya hari ini!
            </p>
        </div>

        <div class="hidden lg:flex items-end gap-3 pr-6">
            <div class="relative">
                <div class="w-24 h-24 rounded-full bg-[#6D5BD0]/10 absolute -top-5 -left-6"></div>
                <div class="relative text-[96px] leading-none text-[#6D5BD0]">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
            </div>
        </div>
    </section>

    {{-- OVERVIEW + PIE CHART --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-7">
        {{-- PIE CHART --}}
        <div class="xl:col-span-2 bg-white rounded-3xl p-6 soft-shadow hover-lift">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">
                        Overview
                    </p>
                    <h3 class="text-xl font-bold text-slate-900 mt-1">
                        Attendance Summary Today
                    </h3>
                </div>

                <div class="text-[#6D5BD0] text-2xl">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                <div class="flex justify-center">
                    <div class="w-full max-w-[320px]">
                        <canvas id="attendancePieChart"></canvas>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center justify-between bg-[#F8F7FC] rounded-2xl px-4 py-4">
                        <div class="flex items-center gap-3">
                            <span class="w-4 h-4 rounded-full bg-[#6D5BD0]"></span>
                            <span class="text-sm font-medium text-slate-700">Hadir Hari Ini</span>
                        </div>
                        <span class="text-lg font-bold text-slate-900">{{ $totalPresentToday }}</span>
                    </div>

                    <div class="flex items-center justify-between bg-[#F8F7FC] rounded-2xl px-4 py-4">
                        <div class="flex items-center gap-3">
                            <span class="w-4 h-4 rounded-full bg-[#E85398]"></span>
                            <span class="text-sm font-medium text-slate-700">Ditolak Hari Ini</span>
                        </div>
                        <span class="text-lg font-bold text-slate-900">{{ $totalRejectedToday }}</span>
                    </div>

                    <div class="flex items-center justify-between bg-[#F8F7FC] rounded-2xl px-4 py-4">
                        <div class="flex items-center gap-3">
                            <span class="w-4 h-4 rounded-full bg-[#F5CF59]"></span>
                            <span class="text-sm font-medium text-slate-700">Belum Absen</span>
                        </div>
                        <span class="text-lg font-bold text-slate-900">{{ $notYetAttendanceToday }}</span>
                    </div>

                    <div class="pt-2 text-sm text-slate-500">
                        Total siswa terdaftar:
                        <span class="font-bold text-slate-800">{{ $totalStudents }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- MINI STATS --}}
        <div class="space-y-4">
            <div class="rounded-2xl bg-[#6D5BD0] px-6 py-5 text-white soft-shadow hover-lift">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-white/80 text-lg">
                        <i class="fa-solid fa-users"></i>
                    </span>
                    <span class="text-xs text-white/80">Students</span>
                </div>

                <h3 class="text-3xl font-black">
                    {{ $totalStudents }}
                </h3>

                <p class="text-xs text-white/80 mt-1">
                    Total Students
                </p>
            </div>

            <div class="rounded-2xl bg-[#F5CF59] px-6 py-5 text-white soft-shadow hover-lift">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-black/80 text-lg">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </span>
                    <span class="text-xs text-black/80">Logs</span>
                </div>

                <h3 class="text-3xl font-black text-black">
                    {{ $totalLogs }}
                </h3>

                <p class="text-xs text-black/80 mt-1">
                    Total Attendance Logs
                </p>
            </div>

            <div class="rounded-2xl bg-[#E9DDFC] px-6 py-5 text-slate-900 soft-shadow hover-lift">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[#6D5BD0] text-lg">
                        <i class="fa-solid fa-user-clock"></i>
                    </span>
                    <span class="text-xs text-slate-500">Pending</span>
                </div>

                <h3 class="text-3xl font-black">
                    {{ $notYetAttendanceToday }}
                </h3>

                <p class="text-xs text-slate-500 mt-1">
                    Not Yet Attendance
                </p>
            </div>
        </div>
    </section>

    {{-- RECENT LOGS --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">Recent Logs</h3>
            <a href="{{ route('admin.logs.index') }}" class="text-sm text-[#6D5BD0] font-semibold hover:underline">
                View All
            </a>
        </div>

        @forelse($recentLogs as $log)
            <div class="bg-white rounded-2xl px-5 py-4 flex items-center justify-between border border-slate-100 soft-shadow hover-lift">
                <div class="flex items-center gap-4">
                    <div class="w-[72px] h-[72px] rounded-xl overflow-hidden bg-slate-100 flex items-center justify-center">
                        @if($log->captured_front)
                            <img src="{{ asset('storage/' . $log->captured_front) }}"
                                 class="w-full h-full object-cover">
                        @else
                            <span class="text-2xl text-slate-400">
                                <i class="fa-solid fa-user"></i>
                            </span>
                        @endif
                    </div>

                    <div>
                        <h4 class="text-sm font-bold text-slate-900">
                            {{ $log->student->name ?? 'Unknown Student' }}
                        </h4>

                        <p class="text-xs text-slate-400 mt-1 max-w-xl">
                            {{ $log->student ? $log->student->class_level . ' ' . $log->student->major . ' ' . $log->student->class_number : '-' }}
                            — {{ $log->attendance_date }} at {{ $log->attendance_time }}
                        </p>

                        <p class="text-xs font-semibold text-slate-700 mt-2">
                            Score: {{ $log->match_score_front ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-5">
                    @if($log->status === 'Hadir')
                        <span class="text-xs font-bold text-green-600 bg-green-100 px-3 py-1 rounded-full">
                            Hadir
                        </span>
                    @else
                        <span class="text-xs font-bold text-red-600 bg-red-100 px-3 py-1 rounded-full">
                            Ditolak
                        </span>
                    @endif

                    <a href="{{ route('admin.logs.index') }}" class="text-slate-400 hover:text-slate-700">
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl px-5 py-8 text-center border border-slate-100 soft-shadow">
                <p class="text-sm text-slate-400">
                    Belum ada log absensi.
                </p>
            </div>
        @endforelse
    </section>

    {{-- CHART JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('attendancePieChart');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Ditolak', 'Belum Absen'],
                datasets: [{
                    data: [
                        {{ $totalPresentToday }},
                        {{ $totalRejectedToday }},
                        {{ $notYetAttendanceToday }}
                    ],
                    backgroundColor: [
                        '#6D5BD0',
                        '#E85398',
                        '#F5CF59'
                    ],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '68%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        padding: 12,
                        cornerRadius: 12
                    }
                }
            }
        });
    </script>

@endsection