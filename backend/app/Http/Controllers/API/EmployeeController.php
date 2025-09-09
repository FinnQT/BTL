<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // GET /api/employees?department_id=1&search=Nguyen&page=1
    public function index(Request $request)
    {
        $q = Employee::query()->with([
            'department:id,code,name',
            'user:id,name,email,role,employee_id'
        ]);

        if ($deptId = $request->get('department_id')) {
            $q->where('department_id', $deptId);
        }

        if ($search = trim($request->get('search', ''))) {
            $q->where(function ($sub) use ($search) {
                $sub->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('hometown', 'like', "%{$search}%");
            });
        }

        return $q->orderBy('employee_code')->paginate($request->integer('per_page', 20));
    }

    // POST /api/employees
    public function store(Request $request)
    {
        $data = $request->validate([
            'department_id' => ['nullable','exists:departments,id'],
            'employee_code' => ['required','string','max:50','unique:employees,employee_code'],
            'full_name'     => ['required','string','max:150'],
            'dob'           => ['nullable','date'],
            'hometown'      => ['nullable','string','max:255'],
        ]);

        $employee = Employee::create($data);
        return response()->json($employee->load('department:id,code,name'), 201);
    }

    // GET /api/employees/{employee}
    public function show(Employee $employee)
    {
        return $employee->load(
            'department:id,code,name',
            'user:id,name,email,role,employee_id'
        );
    }

    // PUT/PATCH /api/employees/{employee}
    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'department_id' => ['nullable','exists:departments,id'],
            'employee_code' => ['sometimes','string','max:50','unique:employees,employee_code,'.$employee->id],
            'full_name'     => ['sometimes','string','max:150'],
            'dob'           => ['nullable','date'],
            'hometown'      => ['nullable','string','max:255'],
        ]);

        $employee->update($data);
        return $employee->load('department:id,code,name','user:id,name,email,role,employee_id');
    }

    // DELETE /api/employees/{employee}
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return response()->noContent();
    }
}
