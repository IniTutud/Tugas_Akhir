<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\AttendanceLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class AttendanceController extends Controller
{
    public function index(): View
    {
        return view('attendance.index');
    }

    public function checkRfid(Request $request): View|RedirectResponse
    {
        $request->validate([
            'rfid_uid' => 'required|string|max:100',
        ]);

        $student = Student::where('rfid_uid', $request->rfid_uid)->first();

        if (!$student) {
            return back()->with('error', 'ID Card tidak terdaftar.');
        }

        if (!$student->photo_front) {
            return back()->with('error', 'Foto referensi wajah depan siswa belum tersedia. Hubungi admin.');
        }

        return view('attendance.camera', [
            'student' => $student
        ]);
    }

    public function captureAttendance(Request $request): RedirectResponse
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'image_front' => 'required|string',
        ]);

        $student = Student::findOrFail($request->student_id);

        if (!$student->photo_front) {
            return back()->with('error', 'Foto referensi wajah depan siswa belum tersedia.');
        }

        $frontPath = $this->saveBase64Image(
            $request->image_front,
            'attendance/front',
            'front_student_' . $student->id
        );

        $frontResult = $this->verifyFace($student->photo_front, $frontPath);

        $frontVerified = $this->isFaceVerified($frontResult);

        $status = $frontVerified ? 'Hadir' : 'Ditolak - Wajah Tidak Cocok';

        $log = AttendanceLog::create([
            'student_id' => $student->id,
            'attendance_date' => now()->toDateString(),
            'attendance_time' => now()->format('H:i:s'),
            'status' => $status,

            'captured_front' => $frontPath,
            'captured_right' => null,
            'captured_left' => null,

            'match_score_front' => $frontResult['distance'] ?? null,
            'match_score_right' => null,
            'match_score_left' => null,
        ]);

        return redirect()->route('attendance.success', $log->id);
    }

    private function saveBase64Image(string $imageData, string $folder, string $prefix): string
    {
        if (!preg_match('/^data:image\/(\w+);base64,/', $imageData)) {
            abort(422, 'Format gambar tidak valid.');
        }

        $imageData = substr($imageData, strpos($imageData, ',') + 1);
        $imageData = base64_decode($imageData);

        if ($imageData === false) {
            abort(422, 'Gagal membaca gambar.');
        }

        $fileName = $prefix . '_' . time() . '_' . uniqid() . '.png';
        $filePath = $folder . '/' . $fileName;

        Storage::disk('public')->put($filePath, $imageData);

        return $filePath;
    }

    private function verifyFace(string $referencePath, string $capturedPath): array
    {
        $referenceFullPath = Storage::disk('public')->path($referencePath);
        $capturedFullPath = Storage::disk('public')->path($capturedPath);

        if (!file_exists($referenceFullPath)) {
            return [
                'verified' => false,
                'distance' => null,
                'error' => 'File referensi tidak ditemukan'
            ];
        }

        if (!file_exists($capturedFullPath)) {
            return [
                'verified' => false,
                'distance' => null,
                'error' => 'File absensi tidak ditemukan'
            ];
        }

        try {
            $response = Http::timeout(120)
                ->attach(
                    'reference',
                    fopen($referenceFullPath, 'r'),
                    basename($referenceFullPath)
                )
                ->attach(
                    'captured',
                    fopen($capturedFullPath, 'r'),
                    basename($capturedFullPath)
                )
                ->post(config('services.face.url') . '/verify');

            if (!$response->successful()) {
                return [
                    'verified' => false,
                    'distance' => null,
                    'error' => 'Python service gagal merespons'
                ];
            }

            return $response->json();

        } catch (\Exception $e) {
            return [
                'verified' => false,
                'distance' => null,
                'error' => $e->getMessage()
            ];
        }
    }

    private function isFaceVerified(array $result): bool
    {
        return isset($result['verified']) && $result['verified'] === true;
    }

    public function success($id): View
    {
        $log = AttendanceLog::with('student')->findOrFail($id);

        return view('attendance.success', [
            'log' => $log
        ]);
    }
}