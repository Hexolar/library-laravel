<?php
namespace App\Http\Controllers;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('name')->get();
        return view('home', ['employees' => $employees]);
    }

    public function login(Employee $employee)
{
    if ($employee->status === 'unavailable') {
        return redirect('/');
    }

    $employee->update(['status' => 'active']);
    session(['employee_id' => $employee->id]);
    return redirect('/loans');
}

public function logout(Request $request)
{
    $request->validate([
        'status' => 'in:available,unavailable',
    ]);

    $employee = Employee::find(session('employee_id'));

    if ($employee) {
        $employee->update(['status' => $request->status]);
    }

    session()->forget('employee_id');
    return redirect('/');
}

    public function setStatus(Request $request, Employee $employee)
    {
        $request->validate([
            'status' => 'required|in:available,unavailable',
        ]);

        $employee->update(['status' => $request->status]);
        return redirect('/');
    }
}
