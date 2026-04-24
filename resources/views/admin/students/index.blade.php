@extends('admin.layout')

@section('page_title', 'Students')

@section('content')

    <div class="flex items-center justify-between gap-4 mb-7">
        <form method="GET" class="flex-1">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search student name, NIS, or RFID..."
                class="w-full max-w-xl bg-white border border-slate-100 rounded-2xl px-5 py-3 outline-none text-sm soft-shadow"
            >
        </form>

        <a href="{{ route('admin.students.create') }}"
           class="bg-[#6D5BD0] text-white px-6 py-3 rounded-2xl text-sm font-semibold soft-shadow">
            + Add Student
        </a>
    </div>

    <div class="space-y-4">
        @forelse($students as $student)
            <div class="bg-white rounded-2xl px-5 py-4 flex items-center justify-between border border-slate-100 soft-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-[76px] h-[76px] rounded-xl overflow-hidden bg-[#F5CF59] flex items-center justify-center">
                        @if($student->photo_front)
                            <img src="{{ asset('storage/' . $student->photo_front) }}"
                                 class="w-full h-full object-cover">
                        @else
                            <span class="text-3xl">👨‍🎓</span>
                        @endif
                    </div>

                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">
                            {{ $student->name }}
                        </h4>

                        <p class="text-xs text-slate-400 mt-1 max-w-xl">
                            NIS: {{ $student->nis }}
                            • RFID: {{ $student->rfid_uid }}
                        </p>

                        <p class="text-xs font-semibold text-slate-700 mt-2">
                            {{ $student->class_level }} {{ $student->major }} {{ $student->class_number }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-5">
                    @if($student->photo_front)
                        <span class="text-xs font-bold text-green-600 bg-green-100 px-3 py-1 rounded-full">
                            Ready
                        </span>
                    @else
                        <span class="text-xs font-bold text-red-600 bg-red-100 px-3 py-1 rounded-full">
                            Empty
                        </span>
                    @endif

                    <a href="{{ route('admin.students.edit', $student) }}"
                       class="text-slate-400 hover:text-slate-700">
                        ✎
                    </a>

                    <form action="{{ route('admin.students.destroy', $student) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                        @csrf
                        @method('DELETE')

                        <button class="text-slate-400 hover:text-red-600">
                            🗑
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl px-5 py-10 text-center border border-slate-100 soft-shadow">
                <p class="text-sm text-slate-400">
                    Belum ada data siswa.
                </p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $students->links() }}
    </div>

@endsection