<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('nis', 'like', '%' . $request->search . '%')
                    ->orWhere('rfid_uid', 'like', '%' . $request->search . '%');
            });
        }

        $students = $query->latest()->paginate(10)->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    public function create(): View
    {
        return view('admin.students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:50|unique:students,nis',
            'name' => 'required|string|max:100',
            'class_level' => 'required|in:10,11,12',
            'major' => 'required|in:RPL,MP,ML,PSPT,TKJ,DKV,AKL,PH,BD',
            'class_number' => 'required|in:1,2,3,4',
            'rfid_uid' => 'required|string|max:100|unique:students,rfid_uid',
            'photo_front' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo_front')) {
            $validated['photo_front'] = $request->file('photo_front')->store('students/front', 'public');
        }

        $validated['photo_right'] = null;
        $validated['photo_left'] = null;

        Student::create($validated);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Student $student): View
    {
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:50|unique:students,nis,' . $student->id,
            'name' => 'required|string|max:100',
            'class_level' => 'required|in:10,11,12',
            'major' => 'required|in:RPL,MP,ML,PSPT,TKJ,DKV,AKL,PH,BD',
            'class_number' => 'required|in:1,2,3,4',
            'rfid_uid' => 'required|string|max:100|unique:students,rfid_uid,' . $student->id,
            'photo_front' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo_front')) {
            if ($student->photo_front) {
                Storage::disk('public')->delete($student->photo_front);
            }

            $validated['photo_front'] = $request->file('photo_front')->store('students/front', 'public');
        }

        $student->update($validated);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        if ($student->photo_front) {
            Storage::disk('public')->delete($student->photo_front);
        }

        if ($student->photo_right) {
            Storage::disk('public')->delete($student->photo_right);
        }

        if ($student->photo_left) {
            Storage::disk('public')->delete($student->photo_left);
        }

        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}