
<script src="https://unpkg.com/@headlessui/vue@latest"></script>
<script src="//unpkg.com/alpinejs" defer></script>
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

        <div x-data="{ open:false, selected:'{{ request('status') ?? '' }}' }" class="relative w-56">

    <input type="hidden" name="status" :value="selected">

    <button type="button" @click="open=!open"
        class="w-full px-4 py-3 rounded-2xl text-sm text-left
               bg-white/20 backdrop-blur-md
               border border-white/30 shadow-md
               hover:shadow-lg transition">

        <span x-text="selected || 'All Status'"></span>
        <span class="float-right opacity-60">⌄</span>
    </button>

    <div x-show="open" @click.outside="open=false"
        x-transition
        class="absolute mt-2 w-full z-50 rounded-2xl overflow-hidden
               bg-white/20 backdrop-blur-xl
               border border-white/30 shadow-lg">

        <div @click="selected=''; open=false"
            class="px-4 py-2 cursor-pointer hover:bg-white/30">
            All Status
        </div>

        <div @click="selected='Hadir'; open=false"
            class="px-4 py-2 cursor-pointer hover:bg-white/30"
            :class="selected==='Hadir' ? 'bg-white/40 font-semibold' : ''">
            Hadir
        </div>

        <div @click="selected='Ditolak - Wajah Tidak Cocok'; open=false"
            class="px-4 py-2 cursor-pointer hover:bg-white/30"
            :class="selected==='Ditolak - Wajah Tidak Cocok' ? 'bg-white/40 font-semibold' : ''">
            Ditolak
        </div>

    </div>
</div>

       <div x-data="{ open:false, selected:'{{ request('class_level') ?? '' }}' }" class="relative w-56">

    <input type="hidden" name="class_level" :value="selected">

    <button type="button" @click="open=!open"
        class="w-full px-4 py-3 rounded-2xl text-sm text-left
               bg-white/20 backdrop-blur-md
               border border-white/30 shadow-md
               hover:shadow-lg transition">

        <span x-text="selected || 'All Class'"></span>
        <span class="float-right opacity-60">⌄</span>
    </button>

    <div x-show="open" @click.outside="open=false"
        x-transition
        class="absolute mt-2 w-full z-50 rounded-2xl overflow-hidden
               bg-white/20 backdrop-blur-xl
               border border-white/30 shadow-lg">

        <div @click="selected=''; open=false"
            class="px-4 py-2 cursor-pointer hover:bg-white/30">
            All Class
        </div>

        @foreach(['10','11','12'] as $level)
        <div @click="selected='{{ $level }}'; open=false"
            class="px-4 py-2 cursor-pointer hover:bg-white/30"
            :class="selected==='{{ $level }}' ? 'bg-white/40 font-semibold' : ''">
            {{ $level }}
        </div>
        @endforeach

    </div>
</div>

      <div x-data="{ open: false, selected: '{{ request('major') ?? '' }}' }" class="relative w-56">

    <!-- Hidden input (Laravel tetap jalan) -->
    <input type="hidden" name="major" :value="selected">

    <!-- Button -->
   <button type="button" @click="open = !open"
        class="w-full px-4 py-2 rounded-xl text-left 
               bg-white/20 backdrop-blur-md 
               border border-white/30 
               shadow-md hover:shadow-lg 
               transition duration-200
               text-gray-800">

        <span x-text="selected || 'All Major'"></span>
        <span class="float-right opacity-60">⌄</span>
    </button>

    <!-- Dropdown -->
    <div x-show="open"
        @click.outside="open = false"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute mt-2 w-full z-50 rounded-xl overflow-hidden
               bg-white/20 backdrop-blur-xl
               border border-white/30 shadow-lg">

        <!-- All -->
        <div @click="selected=''; open=false"
            class="px-4 py-2 cursor-pointer 
                   hover:bg-white/30 transition">
            All Major
        </div>

        <!-- Loop -->
        @foreach(['RPL', 'MP', 'ML', 'PSPT', 'TKJ', 'DKV', 'AKL', 'PH', 'BD'] as $major)
        <div @click="selected='{{ $major }}'; open=false"
            class="px-4 py-2 cursor-pointer transition
                   hover:bg-white/30"
            :class="selected === '{{ $major }}' ? 'bg-white/40 font-semibold' : ''">
            {{ $major }}
        </div>
        @endforeach

    </div>
</div>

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