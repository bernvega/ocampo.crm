<?php

namespace App\Http\Controllers\Employees;

use App\Http\Controllers\Controller;
use App\Services\Employees\EmployeeService;

class EmployeeUserRelationModalController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(int $employee, EmployeeService $service)
    {
        $employee = $service->find($employee);
        abort_if($employee === null, 404);

        $users = $service->availableUsers();

        return view('employees.modals.employee-user-relation', compact('employee', 'users'))->render();
    }
}
