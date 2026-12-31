<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Services\Roles\RoleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RolesController extends Controller
{

    protected array $attributes = ['name' => 'nombre'];

    public function __construct(private readonly RoleService $service) {}

    public function index(Request $request)
    {
        $roles = $this->service->paginate(
            perPage: 15
        );

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $role = new Role();
        $permissions = Permission::query()
            ->orderBy('group')
            ->orderBy('name')
            ->get();

        return view('roles.create', compact('role','permissions'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            $this->getValidationRules(true),
            [],
            $this->attributes
        );

        if ($validator->fails()) {
            return redirect('roles/create')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        $permissionIds = null;

        if ($request->user()->hasPermission('roles.permissions')) {
            $permissionIds = $data['permissions'] ?? [];
        }
        
        $this->service->create(
            data: $data,
            permissionIds: $data['permissions'] ?? []            
        );

        return redirect('roles');
    }

    public function edit(int $id)
    {
        $role = $this->service->find($id);

        if (!$role) {
            abort(404);
        }

        $permissions = Permission::query()
            ->orderBy('group')
            ->orderBy('name')
            ->get();

        return view('roles.edit', compact('role','permissions'));
    }

    public function update(Request $request, int $id)
    {
        $role = $this->service->find($id);

        if (!$role) {
            abort(404);
        }

        $validator = Validator::make(
            $request->all(),
            $this->getValidationRules(
                false,
                $role->id
            ),
            [],
            $this->attributes
        );

        if ($validator->fails()) {
            return redirect("roles/{$id}/edit")
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        $permissionIds = null;

        if ($request->user()->hasPermission('roles.permissions')) {
            $permissionIds = $data['permissions'] ?? [];
        }

        $this->service->update(
            role: $role,
            data: $data,
            permissionIds: $data['permissions']
        );

        return redirect('roles');
    }

    public function destroy(int $id)
    {
        $role = $this->service->find($id);

        if (!$role) {
            abort(404);
        }

        $deleted = $this->service->delete($role);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'No es posible eliminar el rol porque tiene usuarios asignados.'
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rol eliminado correctamente.'
        ], 200);

    }

    protected function getValidationRules(bool $create = false,?int $roleId = null): array {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:roles,name' .
                    (!$create && $roleId !== null
                        ? ',' . $roleId
                        : '')
            ],

            'permissions' => [
                'nullable',
                'array'
            ],

            'permissions.*' => [
                'integer',
                'exists:permissions,id'
            ],
        ];
    }

}
