<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q', '');
        $departmentId = $request->query('department_id', '');
        $status = $request->query('status', ''); // active / inactive / ''

        $employees = Employee::query()
            ->with('department')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('position', 'like', "%{$q}%");
                });
            })
            ->when($departmentId !== '', function ($query) use ($departmentId) {
                $query->where('department_id', $departmentId);
            })
            ->when($status !== '', function ($query) use ($status) {
                if ($status === 'active') {
                    $query->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $query->where('is_active', false);
                }
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $departments = Department::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.employees.index', compact('employees', 'departments', 'q', 'departmentId', 'status'));
    }

    public function create()
    {
        $departments = Department::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Employee::create([
            'department_id' => $validated['department_id'],
            'name' => $validated['name'],
            'position' => $validated['position'] ?? null,
            'is_active' => (bool)($validated['is_active'] ?? true),
        ]);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        $departments = Department::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $employee->update([
            'department_id' => $validated['department_id'],
            'name' => $validated['name'],
            'position' => $validated['position'] ?? null,
            'is_active' => (bool)($validated['is_active'] ?? $employee->is_active),
        ]);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Pegawai berhasil diperbarui.');
    }

    public function toggle(Employee $employee)
    {
        $employee->update([
            'is_active' => !$employee->is_active,
        ]);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Status pegawai berhasil diubah.');
    }
}
