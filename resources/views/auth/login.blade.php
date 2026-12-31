@extends('layouts.guest')

@section('content')

            <form method="POST" action="{{ route('login') }}">
                <div class="login-container">
                    <div class="login-card">

                        @csrf                
                        <h2 class="login-title">Iniciar sesión</h2>
                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <input type="text" id="login" name="login" class="block w-full " value="" autocomplete="login" placeholder="Usuario o Email" autofocus="on">
                        <x-input-error :messages="$errors->get('login')" class="mt-2" />

                        <input type="password" id="password" name="password" class="block w-full " value="" autocomplete="password" placeholder="Contraseña">                        
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />

                        <oca-input-checkbox></oca-input-checkbox>
                        
                        <div class="login-actions">

                        @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
                            @endif

                            <a href="{{ route('register') }}">{{ __('Register') }}</a>
                        </div>
                        

                        <x-oca-primary-button class="login-btn">
                            {{ __('Login') }}
                        </x-oca-primary-button>                        

                        <p id="loginError" class="login-error hidden">
                            Usuario o contraseña incorrectos
                        </p>
                        
                    </div>
                </div>
            </form>

@endsection