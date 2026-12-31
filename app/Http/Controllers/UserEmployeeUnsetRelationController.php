<?php

namespace App\Http\Controllers;

use App\Services\Employees\EmployeeService;
use App\Services\Users\UserService;

class UserEmployeeUnsetRelationController extends Controller
{
    public function __invoke(int $id, UserService $userService, EmployeeService $employeeService)
    {
        $user = $userService->find($id);
        abort_if($user === null, 404);

        $employee = $user->employee;
        abort_if($employee === null, 404);

        $employeeService->unassignUser($employee);

        return response()->json([
            'success' => true,
            'data' => 'Se quitó la relación correctamente',
        ], 200);
    }
}
