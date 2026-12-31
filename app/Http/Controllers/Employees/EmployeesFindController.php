<?php

namespace App\Http\Controllers\Employees;

use App\Http\Controllers\Controller;
use App\Services\Employees\EmployeeService;
use Illuminate\Http\Request;

class EmployeesFindController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, EmployeeService $service)
    {
        $employees = $service->search(trim((string) $request->input('query', '')));

        $view = view('employees.findresults', compact('employees'))->render();

        return response()->json([
            'success' => true,
            'data' => $view,
        ], 200);

    }
}
