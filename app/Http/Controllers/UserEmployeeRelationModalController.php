<?php

namespace App\Http\Controllers;

use App\Services\Employees\EmployeeService;
use App\Services\Users\UserService;

class UserEmployeeRelationModalController extends Controller
{
    public function __invoke(int $user, UserService $userService, EmployeeService $employeeService)
    {
        $user = $userService->find($user);
        abort_if($user === null, 404);

        $employees = $employeeService->availableForUser();

        return view('users.modals.user-employee-relation', compact('user', 'employees'))->render();
    }
}
