<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index(Request $request)
    {
        // Tangkap query search (jika ada)
        $search = $request->input('search');

        // Bangun query dengan kondisi where jika search terisi
        $divisions = Division::when($search, function ($q, $search) {
            $q->where('name', 'like', '%' . $search . '%');
        })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();  // supaya pagination mempertahankan ?search=

        return view('divisions.index', compact('divisions'));
    }

    public function create()
    {
        return view('divisions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:divisions,name',
        ]);

        Division::create($request->only('name'));
        return redirect()->route('divisions.index')
            ->with('success', 'Divisi berhasil ditambah.');
    }

    public function edit(Division $division)
    {
        return view('divisions.edit', compact('division'));
    }

    public function update(Request $request, Division $division)
    {
        $request->validate([
            'name' => 'required|unique:divisions,name,' . $division->id,
        ]);

        $division->update($request->only('name'));
        return redirect()->route('divisions.index')
            ->with('success', 'Divisi berhasil diubah.');
    }

    public function destroy(Division $division)
    {
        $division->delete();
        return back()->with('success', 'Divisi berhasil dihapus.');
    }
}
