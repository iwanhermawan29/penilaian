<?php

namespace App\Http\Controllers;

use App\Models\PerformanceRating;
use Illuminate\Http\Request;

class PerformanceApprovalController extends Controller
{
    /**
     * Tampilkan daftar penilaian yang belum di‐approve oleh Direktur
     */
    public function index()
    {
        $pending = PerformanceRating::where('approve_direktur', false)
            ->with('employee', 'rater')
            ->paginate(10);

        return view('performance-ratings.approve-list', compact('pending'));
    }

    /**
     * Proses approval: ubah kolom approve_direktur jadi true
     */
    public function approve(PerformanceRating $performanceRating)
    {
        $performanceRating->update(['approve_direktur' => true]);

        return back()->with('success', 'Penilaian telah di‐approve.');
    }
}
