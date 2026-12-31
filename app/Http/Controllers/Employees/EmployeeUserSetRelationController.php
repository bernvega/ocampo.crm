<?php

namespace App\Http\Controllers\Employees;

use App\Http\Controllers\Controller;
use App\Http\Requests\Employees\AssignEmployeeUserRequest;
use App\Services\Employees\EmployeeService;

class EmployeeUserSetRelationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(AssignEmployeeUserRequest $request, int $id, EmployeeService $service)
    {
        $employee = $service->find($id);
        abort_if($employee === null, 404);

        $employee = $service->assignUser($employee, $request->validated('userid'));
        $view = view('employees.partials.employee-user', compact('employee'))->render();

        return response()->json([
            'success' => true,
            'data' => $view,
        ], 200);

    }
}
