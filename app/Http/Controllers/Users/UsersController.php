<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\Users\UserService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UsersController extends Controller
{

    public function __construct(
        private readonly UserService $service
    ) {
    }

    
    private $attributes = [
        'username' => 'Nombre de Usuario',
        'name' => 'Nombre',
        'email' => 'Correo electrónico',
        'password' => 'Contraseña',
        'password_confirmation' => 'Confirmar contraseña'
    ];

    public function index(Request $request) {
        $users = $this->service->paginate(
            perPage: 15,
            search: $request->input('search_text'),
            authorized: $request->has('authorized')
                ? $request->boolean('authorized')
                : null
        );

        if($request->input('search_text')) {
            return view('users.index',compact('users'))->with(['search' => $request->input('search_text')]);
        }
        return view('users.index',compact('users'));


    }

    public function create() {
        $user = new User();
        $roles = Role::query()->orderBy('name')->get();

        return view('users.create', compact('user', 'roles'));
    }

    public function edit($id, Request $request) {
        $user = $this->service->find($id);
        if (!$user) {
            abort(404);
        }
        $roles = Role::query()
            ->orderBy('name')
            ->get();        

        return view('users.edit', compact('user','roles'));
    }

    public function update($id, Request $request) {        
        $user = $this->service->find($id);
        if (!$user) {
            abort(404);
        }

        $validator = Validator::make($request->all(),$this->getValidationRules($request->filled('password')),[],$this->attributes);
        
        if ($validator->fails()) {
            return redirect('users/'.$user->id.'/edit')
                        ->withErrors($validator)
                        ->withInput();
        }
        
        $data = $validator->validated();
        $this->service->update(
            user: $user,
            data: $data,
            roleIds: $data['roles'] ?? []
        );
        $user->save();
        return redirect('users');
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), $this->getValidationRules(true),[],$this->attributes);

        if ($validator->fails()) {
            return redirect('users/create')
                        ->withErrors($validator)
                        ->withInput();
        }

        $data = $validator->validated();        

        $this->service->create(
                data: $data,
                roleIds: $data['roles'] ?? []
        );

        return redirect('users');

    }

    public function destroy($id, Request $request) {

        $user = User::find($id);

        if (!$user) {
            abort(404);
        }
        
        try {
            $this->service->delete($user);
            return response()->json([
                'success' => true,
                'message' => 'Usuario eliminado correctamente.'
            ], 200);

        } catch (EmployeeException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->getMessage()
            ], 200);
        }

    }

    public function authorize($id, Request $request) {

        $user = User::find($id);

        if (!$user) {
            abort(404);
        }
        
        $this->service->authorize($user);

        return response()->json([
            'success' => true,
            'message' => 'Usuario autorizado correctamente.'
        ], 200);

    }

    public function buckets($id) {
        $user = User::find($id);
        $assignments = $this->service->assignments($user);
        return view('users.buckets', compact('assignments','user'));
    }

    protected function getValidationRules(bool $updated) {
        $rules = [
                'username' => 'required',
                'name' => 'required',
                'email' => 'nullable|string|email|max:255',
                'password' => $updated
                    ? [
                        'required',
                        'confirmed',
                        'min:8'
                    ]
                    : [
                        'nullable',
                        'confirmed',
                        'min:8'
                    ],

                'roles' => [
                    'nullable',
                    'array',
                ],
                'roles.*' => [
                    'integer',
                    'exists:roles,id',
                ],
        ];
        if($updated) {
            $rules['password'] = 'min:6|required_with:password_confirmation|same:password_confirmation';
            $rules['password_confirmation'] = 'min:6';
        }
        return $rules;
    }


}
