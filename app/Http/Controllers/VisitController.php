<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visit;
use App\Models\Student;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class VisitController extends Controller
{
    // Menampilkan form untuk mencatat kunjungan
    public function create()
    {
        $students = Student::orderBy('name')->get();
        return view('visits.create', ['students' => $students]);
    }

    // Menyimpan data kunjungan baru
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
        ]);

        $today = Carbon::today();
        $alreadyVisited = Visit::where('student_id', $request->student_id)
            ->whereDate('visit_time', $today)
            ->exists();

        if ($alreadyVisited) {
            return redirect()->back()->with('success', 'Kunjungan hari ini sudah tercatat untuk siswa tersebut.');
        }

        $visit = Visit::create([
            'student_id' => $request->student_id,
            'visit_time' => now(),
        ]);

        // increment visits_count on student
        Student::where('id', $request->student_id)->increment('visits_count');

        return redirect()->route('dashboard')->with('success', 'Kunjungan berhasil dicatat!');
    }
    
    // Menampilkan laporan (contoh sederhana)
    public function report(Request $request)
    {
        $query = Visit::with(['student'])->orderByDesc('visit_time');

        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $studentId = $request->input('student_id');

        if ($dateFrom) {
            $query->whereDate('visit_time', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('visit_time', '<=', $dateTo);
        }
        if ($studentId) {
            $query->where('student_id', $studentId);
        }

        // Export CSV
        if ($request->get('export') === 'csv') {
            $filename = 'laporan_kunjungan_' . now()->format('Ymd_His') . '.csv';
            $rows = $query->get()->map(function ($v) {
                return [
                    $v->visit_time,
                    optional($v->student)->nisn,
                    optional($v->student)->name,
                    optional($v->student)->class,
                ];
            });
            $header = ['Tanggal', 'NISN', 'Nama', 'Kelas'];

            return response()->streamDownload(function () use ($header, $rows) {
                $output = fopen('php://output', 'w');
                fputcsv($output, $header);
                foreach ($rows as $r) {
                    fputcsv($output, $r);
                }
                fclose($output);
            }, $filename, [
                'Content-Type' => 'text/csv',
            ]);
        }

        $visits = $query->paginate(20)->withQueryString();
        $students = Student::orderBy('name')->get(['id', 'name']);

        return view('visits.report', [
            'visits' => $visits,
            'students' => $students,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'studentId' => $studentId,
        ]);
    }
}
