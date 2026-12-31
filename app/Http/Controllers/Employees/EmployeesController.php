<?php

namespace App\Http\Controllers\Employees;

use App\Exceptions\EmployeeException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employees\StoreEmployeeRequest;
use App\Http\Requests\Employees\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Services\Employees\EmployeeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeesController extends Controller
{
    public function __construct(
        private readonly EmployeeService $service
    ) {}

    public function index(Request $request): View
    {
        $search = $request->input('search_text');
        $employees = $this->service->paginate(
            perPage: 15,
            search: $search,
            active: true
        );

        return view('employees.index', compact('employees', 'search'));
    }

    public function create(): View
    {
        $employee = new Employee;

        return view('employees.create', compact('employee'));
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect('employees');
    }

    public function edit(int $id): View
    {
        $employee = $this->service->find($id);

        abort_if($employee === null, 404);

        return view('employees.edit', compact('employee'));
    }

    public function update(int $id, UpdateEmployeeRequest $request): RedirectResponse
    {
        $employee = $this->service->find($id);

        abort_if($employee === null, 404);

        $this->service->update($employee, $request->validated());

        return redirect('employees');
    }

    public function destroy(int $id): JsonResponse
    {
        $employee = $this->service->find($id);

        abort_if($employee === null, 404);

        try {
            $this->service->delete($employee);

            return response()->json([
                'success' => true,
                'message' => 'Empleado eliminado correctamente.',
            ], 200);
        } catch (EmployeeException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->getMessage(),
            ], 200);
        }
    }
}
