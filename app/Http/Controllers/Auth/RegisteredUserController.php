<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\NewUserRegisteredNotification;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);


        $isFirstUser = User::count() === 0;

        $user = User::create([
            'username'   => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'active' => true,
            'authorized' => $isFirstUser ? true : false,
            'password' => Hash::make($request->password),
            'created_at' => Carbon::now()->format('Y-d-m H:i:s'),
            'updated_at' => Carbon::now()->format('Y-d-m H:i:s'),
        ]);

        if ($isFirstUser) {
            // Al ser el primer usuario/administrador, sí le iniciamos sesión de inmediato
            auth()->login($user);
            
            return redirect()->intended('dashboard')
                ->with('status', '¡Bienvenido!');
        }


        event(new Registered($user));

        //Auth::login($user);

        $adminEmails = [
            'bernardino.vega@ocampocano.com.mx',
            'bernardino_vega@ocampocano.com',
        ];

        Notification::route('mail', $adminEmails)
        ->notify(new NewUserRegisteredNotification($user)); 

        return redirect()->route('login')
        ->with('status', 'Tu registro ha sido exitoso. Un administrador debe autorizar tu cuenta antes de que puedas iniciar sesión.');
    }

}
