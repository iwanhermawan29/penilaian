<?php

namespace App\Http\Controllers;

use App\Models\PerformanceRating;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PerformanceReportController extends Controller
{
    /**
     * Tampilkan laporan penilaian yang sudah di-approve Direktur,
     * dengan opsi filter periode tanggal.
     */
    public function index(Request $request)
    {
        $query = PerformanceRating::with(['employee', 'rater', 'competencies'])
            ->where('approve_direktur', true);

        // filter by tanggal mulai dan tanggal akhir
        if ($request->filled('start_date')) {
            $query->whereDate('rated_at', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('rated_at', '<=', $request->input('end_date'));
        }

        $ratings = $query->orderByDesc('rated_at')->paginate(15)->appends($request->only(['start_date', 'end_date']));

        return view('performance-ratings.report', compact('ratings'));
    }

    /**
     * Cetak PDF laporan berdasarkan filter periode.
     */
    public function print(Request $request)
    {
        $query = PerformanceRating::with(['employee', 'rater', 'competencies'])
            ->where('approve_direktur', true);

        if ($request->filled('start_date')) {
            $query->whereDate('rated_at', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('rated_at', '<=', $request->input('end_date'));
        }

        $ratings = $query->orderByDesc('rated_at')->get();

        $pdf = Pdf::loadView('performance-ratings.report-pdf', compact('ratings', 'request'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan_penilaian.pdf');
    }
}
