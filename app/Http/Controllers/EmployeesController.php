<?php

namespace App\Http\Controllers;

use App\Models\Employees;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EmployeesController extends Controller
{
    public function index()
    {
        $employees = Employees::all();

        return Inertia::render('Employees', [
            'employees' => $employees,
        ]);
    }

    public function getAllEmployees()
    {
        $employees = Employees::all();

        return response()->json($employees);
    }

    public function searchEmployees(Request $request)
    {
        $query = $request->input('query');

        if (empty($query)) {
            return response()->json([]);
        }

        $employees = Employees::where('name', 'LIKE', "%{$query}%")
            ->orWhere('department', 'LIKE', "%{$query}%")
            ->get();

        return response()->json($employees);
    }

    public function create()
    {
        return Inertia::render('EmployeeCreate');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric',
            'status' => 'required|string|max:255',
        ]);

        $employee = Employees::create($validated);

        return redirect()->route('employees.show', $employee->id)->with('success', 'Employee created successfully!');
    }

    public function show($id)
    {
        $employee = Employees::findOrFail($id);

        return Inertia::render('EmployeeDetail', [
            'employee' => $employee,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric',
            'status' => 'required|string|max:255',
        ]);

        $employee = Employees::findOrFail($id);
        $employee->update($validated);

        return redirect()->route('employees.show', $id)->with('success', 'Employee updated successfully!');
    }

    public function destroy(Request $request)
    {
        $id = $request->input('id');

        $employee = Employees::findOrFail($id);
        $employee->delete();

        return response()->json(['success' => true, 'message' => 'Employee deleted successfully']);
    }
}
