<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    // GET /api/departments?search=IT&page=1
    public function index(Request $request)
    {
        $q = Department::query();

        if ($search = trim($request->get('search', ''))) {
            $q->where(function ($sub) use ($search) {
                $sub->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $q->orderBy('code')->paginate($request->integer('per_page', 20));
    }

    // POST /api/departments
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required','string','max:50','unique:departments,code'],
            'name' => ['required','string','max:150'],
            'description' => ['nullable','string','max:500'],
        ]);

        $dept = Department::create($data);
        return response()->json($dept, 201);
    }

    // GET /api/departments/{department}
    public function show(Department $department)
    {
        return $department;
    }

    // PUT/PATCH /api/departments/{department}
    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'code' => ['sometimes','string','max:50','unique:departments,code,'.$department->id],
            'name' => ['sometimes','string','max:150'],
            'description' => ['nullable','string','max:500'],
        ]);

        $department->update($data);
        return $department;
    }

    // DELETE /api/departments/{department}
    public function destroy(Department $department)
    {
        $department->delete();
        return response()->noContent();
    }
}
