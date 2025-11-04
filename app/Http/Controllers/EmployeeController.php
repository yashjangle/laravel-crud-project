<?php

namespace App\Http\Controllers;

use App\Models\Employee;
// use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::orderBy('created_at', 'desc')->get();
        return view('employees.index',['employees' => $employees]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|unique:employees,email',
            'phone' => 'required|numeric',
            'address' => 'required',
            'position' => 'required',
            'salary' => 'required|numeric'
        ]);

        if($validator->fails()){
            return redirect(route('employees.create'))->withErrors($validator)->withInput();
        }

        $employee = new Employee();
        $employee->name = $request->name;
        $employee->email = $request->email;
        $employee->phone = $request->phone;
        $employee->address = $request->address;
        $employee->position = $request->position;
        $employee->salary = $request->salary;
        $employee->save();

        return redirect(route('employees.index'))->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $employee = Employee::findorFail($id);
        return view('employees.edit', ['employee' => $employee]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
          $employee = Employee::findorFail($id);

         $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required|numeric',
            'address' => 'required',
            'position' => 'required',
            'salary' => 'required|numeric'
        ]);

        if($validator->fails()){
            return redirect(route('employees.edit',$employee->id))->withErrors($validator)->withInput();
        }

        $employee->name = $request->name;
        $employee->email = $request->email;
        $employee->phone = $request->phone;
        $employee->address = $request->address;
        $employee->position = $request->position;
        $employee->salary = $request->salary;
        $employee->save();

        return redirect(route('employees.index'))->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
          $employee = Employee::findorFail($id);
          $employee->delete();

          return redirect(route('employees.index'))->with('success', 'Employee deleted successfully.');
    }
}
