<?php

namespace App\Http\Controllers\Employees;

use App\Http\Controllers\Controller;
use App\Services\Employees\EmployeeService;

class EmployeeUserUnsetRelationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id, EmployeeService $service)
    {
        $employee = $service->find($id);
        abort_if($employee === null, 404);

        $service->unassignUser($employee);

        return response()->json([
            'success' => true,
            'data' => 'Se quitó la relación correctamente',
        ], 200);

    }
}
