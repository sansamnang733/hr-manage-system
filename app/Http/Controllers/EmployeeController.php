<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function create()
{
    return view('employee.create');
}

public function store(Request $request)
{
    $request->validate([
        'employee_code' => 'required|unique:employees',
        'full_name' => 'required',
        'gender' => 'required',
        'dob' => 'required|date',
        'email' => 'required|email|unique:employees',
        'employee_type' => 'required',
        'status' => 'required',
    ]);

    $data = $request->all();

    if ($request->hasFile('profile')) {
        $file = $request->file('profile');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('employees', $filename, 'public');
        $data['profile'] = $filename;
    }

    Employee::create($data);

    return redirect()->back()->with('success', 'Employee created successfully!');
}

}
