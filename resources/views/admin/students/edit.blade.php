@extends('admin.layout')

@section('page_title', 'Edit Student')

@section('content')
    <div class="bg-white rounded-3xl border border-slate-200 p-8">
        <form action="{{ route('admin.students.update', $student) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.students.form', ['student' => $student])

            <div class="flex gap-3">
                <button class="bg-[#6D5BD0] text-white px-6 py-3 rounded-2xl font-semibold">
                    Update
                </button>

                <a href="{{ route('admin.students.index') }}" class="bg-slate-100 text-slate-600 px-6 py-3 rounded-2xl font-semibold">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection