<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use App\Models\PerformanceRating;
use App\Models\Employee;
use App\Models\Competency;
use Illuminate\Http\Request;

class PerformanceRatingController extends Controller
{
    public function index()
    {
        $ratings = PerformanceRating::with('employee')
            ->orderByDesc('rated_at')
            ->paginate(10);

        return view('performance-ratings.index', compact('ratings'));
    }

    public function create()
    {
        $employees   = Employee::orderBy('name')->get();
        $competencies = Competency::orderBy('name')->get();

        return view('performance-ratings.create', [
            'employees'    => $employees,
            'competencies' => $competencies,
            'isEdit'       => false,               // ← tambahkan ini
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id'  => 'required|exists:employees,id',
            'rated_at'     => 'required|date',
            'notes'        => 'nullable|string',
            'competencies' => 'required|array',
        ]);

        $scores = $request->input('competencies'); // [competency_id => score]
        $sum    = array_sum($scores);
        $count  = count($scores);

        $data['overall_score'] = $count ? round($sum / $count, 2) : 0;
        $data['rated_by'] = Auth::id();

        // simpan header penilaian
        $rating = PerformanceRating::create($data);

        // Siapkan data untuk pivot attach: [compId => ['score'=>...], ...]
        $attach = [];
        foreach ($scores as $compId => $score) {
            $attach[$compId] = ['score' => $score];
        }

        // Attach semua skor dalam satu query
        $rating->competencies()->attach($attach);

        return redirect()
            ->route('performance-ratings.index')
            ->with('success', 'Penilaian berhasil disimpan.');
    }
    public function show(PerformanceRating $performanceRating)
    {
        $performanceRating->load('employee', 'rater', 'competencies');
        return view('performance-ratings.show', compact('performanceRating'));
    }

    public function edit(PerformanceRating $performanceRating)
    {
        $employees    = Employee::orderBy('name')->get();
        $competencies = Competency::orderBy('name')->get();
        $performanceRating->load('competencies');

        return view('performance-ratings.edit', compact('performanceRating', 'employees', 'competencies'));
    }

    public function update(Request $request, PerformanceRating $performanceRating)
    {
        $data = $request->validate([
            'employee_id'  => 'required|exists:employees,id',
            'rated_at'     => 'required|date',
            'notes'        => 'nullable|string',
            'competencies' => 'required|array',
        ]);

        $scores = $request->input('competencies');
        $sum    = array_sum($scores);
        $count  = count($scores);
        $data['overall_score'] = $count ? round($sum / $count, 2) : 0;

        $performanceRating->update($data);

        $performanceRating->competencies()->sync(
            array_map(fn($s) => ['score' => $s], $scores),
            array_keys($scores)
        );

        return redirect()
            ->route('performance-ratings.index')
            ->with('success', 'Penilaian berhasil diperbarui.');
    }

    public function destroy(PerformanceRating $performanceRating)
    {
        $performanceRating->delete();
        return back()->with('success', 'Penilaian berhasil dihapus.');
    }

    public function print(PerformanceRating $performanceRating)
    {
        // Muat relasi untuk view
        $performanceRating->load('employee', 'rater', 'competencies');

        // Generate PDF dari view khusus
        $pdf = Pdf::loadView('performance-ratings.pdf', [
            'r' => $performanceRating
        ])->setPaper('a4', 'portrait');

        // Stream langsung ke browser (inline), atau gunakan download()
        return $pdf->stream('penilaian_' . $performanceRating->employee->name . '.pdf');
    }
}
