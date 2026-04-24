@extends('admin.layout')

@section('page_title', 'Logs')

@section('content')

    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-7">
        <input
            type="date"
            name="date"
            value="{{ request('date') }}"
            class="bg-white border border-slate-100 rounded-2xl px-4 py-3 outline-none text-sm soft-shadow"
        >

        <select name="status" class="bg-white border border-slate-100 rounded-2xl px-4 py-3 outline-none text-sm soft-shadow">
            <option value="">All Status</option>
            <option value="Hadir" @selected(request('status') == 'Hadir')>Hadir</option>
            <option value="Ditolak - Wajah Tidak Cocok" @selected(request('status') == 'Ditolak - Wajah Tidak Cocok')>Ditolak</option>
        </select>

        <select name="class_level" class="bg-white border border-slate-100 rounded-2xl px-4 py-3 outline-none text-sm soft-shadow">
            <option value="">All Class</option>
            @foreach(['10', '11', '12'] as $level)
                <option value="{{ $level }}" @selected(request('class_level') == $level)>{{ $level }}</option>
            @endforeach
        </select>

        <select name="major" class="bg-white border border-slate-100 rounded-2xl px-4 py-3 outline-none text-sm soft-shadow">
            <option value="">All Major</option>
            @foreach(['RPL', 'MP', 'ML', 'PSPT', 'TKJ', 'DKV', 'AKL', 'PH', 'BD'] as $major)
                <option value="{{ $major }}" @selected(request('major') == $major)>{{ $major }}</option>
            @endforeach
        </select>

        <button class="bg-[#6D5BD0] text-white rounded-2xl px-5 py-3 font-semibold text-sm soft-shadow">
            Apply
        </button>
    </form>

    <div class="space-y-4">
        @forelse($logs as $log)
            <div class="bg-white rounded-2xl px-5 py-4 flex items-center justify-between border border-slate-100 soft-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-[76px] h-[76px] rounded-xl overflow-hidden bg-slate-100 flex items-center justify-center">
                        @if($log->captured_front)
                            <img src="{{ asset('storage/' . $log->captured_front) }}"
                                 class="w-full h-full object-cover">
                        @else
                            <span class="text-3xl">👤</span>
                        @endif
                    </div>

                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">
                            {{ $log->student->name ?? '-' }}
                        </h4>

                        <p class="text-xs text-slate-400 mt-1 max-w-xl">
                            {{ $log->student ? $log->student->class_level . ' ' . $log->student->major . ' ' . $log->student->class_number : '-' }}
                            • {{ $log->attendance_date }}
                            • {{ $log->attendance_time }}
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

                    <span class="text-slate-300">⋮</span>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl px-5 py-10 text-center border border-slate-100 soft-shadow">
                <p class="text-sm text-slate-400">
                    Belum ada log absensi.
                </p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $logs->links() }}
    </div>

@endsection