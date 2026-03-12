<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q', '');
        $status = $request->query('status', ''); // active / inactive / ''

        $departments = Department::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%");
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

        return view('admin.departments.index', compact('departments', 'q', 'status'));
    }

    public function create()
    {
        return view('admin.departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Department::create([
            'name' => $validated['name'],
            'is_active' => (bool)($validated['is_active'] ?? true),
        ]);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Bidang/Unit berhasil ditambahkan.');
    }

    public function edit(Department $department)
    {
        return view('admin.departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name,' . $department->id],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $department->update([
            'name' => $validated['name'],
            'is_active' => (bool)($validated['is_active'] ?? $department->is_active),
        ]);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Bidang/Unit berhasil diperbarui.');
    }

    public function toggle(\App\Models\Department $bidang)
{
    $bidang->is_active = !$bidang->is_active;
    $bidang->save();

    return redirect()
        ->route('admin.bidang.index')
        ->with('success', 'Status bidang berhasil diperbarui.');
}

}
