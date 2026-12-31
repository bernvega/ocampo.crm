@extends('layouts.guest')

@section('content')

    <form method="POST" action="{{ route('password.email') }}">
    <div class="login-container">
        <div class="login-card">

            <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

                @csrf

                <!-- Email Address -->

                <x-input-label for="email" :value="__('Email')" />
                <input type="text" id="email" name="email" class="block w-full " value="" autocomplete="email" placeholder="" required="required">            


                <div class="flex items-center justify-end mt-4">
                    <x-oca-primary-button>
                        {{ __('Email Password Reset Link') }}
                    </x-oca-primary-button>
                </div>
            </div>
        </div>
    </form>

    @endsection