<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Ringkasan
        $totalVisitors = DB::table('visits')->count();

        // 7 hari terakhir untuk chart
        $days = collect(range(0,6))->map(function ($i) {
            return Carbon::today()->subDays(6 - $i);
        });
        $dailyCounts = DB::table('visits')
            ->select(DB::raw('DATE(visit_time) as d'), DB::raw('COUNT(*) as c'))
            ->whereDate('visit_time', '>=', Carbon::today()->subDays(6))
            ->groupBy(DB::raw('DATE(visit_time)'))
            ->pluck('c', 'd');
        $chartLabels = $days->map->format('d M');
        $chartData = $days->map(function ($d) use ($dailyCounts) {
            return (int) ($dailyCounts[$d->toDateString()] ?? 0);
        });

        // Top 10 pemeringkatan
        $rankings = DB::table('visits')
            ->join('students', 'visits.student_id', '=', 'students.id')
            ->select('students.nisn', 'students.name', 'students.class', DB::raw('count(visits.student_id) as total_visits'))
            ->groupBy('students.nisn', 'students.name', 'students.class')
            ->orderBy('total_visits', 'desc')
            ->take(10) // Ambil 10 teratas
            ->get();

        return view('layout.dashboard', [
            'rankings' => $rankings,
            'totalVisitors' => $totalVisitors,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
        ]);
    }
}