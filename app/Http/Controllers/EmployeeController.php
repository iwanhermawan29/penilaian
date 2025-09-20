<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Division;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $employees = Employee::with('division')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString(); // biar ?search=… tetap ada di pagination

        return view('employees.index', compact('employees'));
    }
    public function create()
    {
        $divisions = Division::orderBy('name')->get();
        return view('employees.create', compact('divisions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'nip'          => 'required|string|unique:employees,nip',
            'division_id'  => 'required|exists:divisions,id',
            'position'     => 'required|string|max:255',
            'joined_at'    => 'required|date',
        ]);

        Employee::create($data);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Karyawan berhasil ditambah.');
    }

    public function edit(Employee $employee)
    {
        $divisions = Division::orderBy('name')->get();
        return view('employees.edit', compact('employee', 'divisions'));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'nip'          => 'required|string|unique:employees,nip,' . $employee->id,
            'division_id'  => 'required|exists:divisions,id',
            'position'     => 'required|string|max:255',
            'joined_at'    => 'required|date',
        ]);

        $employee->update($data);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Karyawan berhasil diubah.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return back()->with('success', 'Karyawan berhasil dihapus.');
    }
}
