<?php

namespace App\Http\Controllers;

use App\Http\Requests\Employees\AssignUserEmployeeRequest;
use App\Services\Employees\EmployeeService;
use App\Services\Users\UserService;

class UserEmployeeSetRelationController extends Controller
{
    public function __invoke(
        AssignUserEmployeeRequest $request,
        int $id,
        UserService $userService,
        EmployeeService $employeeService
    ) {
        $user = $userService->find($id);
        abort_if($user === null, 404);

        $employee = $employeeService->find($request->validated('employeeid'));
        abort_if($employee === null, 404);

        $employeeService->assignUser($employee, $user->id);
        $user = $userService->find($user->id);

        $view = view('users.partials.user-employee', compact('user'))->render();

        return response()->json([
            'success' => true,
            'data' => $view,
        ], 200);
    }
}
