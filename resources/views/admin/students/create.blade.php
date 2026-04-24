@extends('admin.layout')

@section('page_title', 'Create Student')

@section('content')
    <div class="bg-white rounded-3xl border border-slate-200 p-8">
        <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('admin.students.form', ['student' => null])

            <div class="flex gap-3">
                <button class="bg-[#6D5BD0] text-white px-6 py-3 rounded-2xl font-semibold">
                    Save
                </button>

                <a href="{{ route('admin.students.index') }}" class="bg-slate-100 text-slate-600 px-6 py-3 rounded-2xl font-semibold">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection