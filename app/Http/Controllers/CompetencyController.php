<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use App\Models\Category;
use Illuminate\Http\Request;

class CompetencyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $competencies = Competency::with('category')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();  // memastikan pagination mempertahankan ?search=

        return view('competencies.index', compact('competencies'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('competencies.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|unique:competencies,name',
            'weight'      => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        Competency::create($data);

        return redirect()
            ->route('competencies.index')
            ->with('success', 'Kompetensi berhasil ditambah.');
    }

    public function edit(Competency $competency)
    {
        $categories = Category::orderBy('name')->get();
        return view('competencies.edit', compact('competency', 'categories'));
    }

    public function update(Request $request, Competency $competency)
    {
        $data = $request->validate([
            'name'        => 'required|unique:competencies,name,' . $competency->id,
            'weight'      => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $competency->update($data);

        return redirect()
            ->route('competencies.index')
            ->with('success', 'Kompetensi berhasil diubah.');
    }

    public function destroy(Competency $competency)
    {
        $competency->delete();
        return back()->with('success', 'Kompetensi berhasil dihapus.');
    }
}
