@extends('layouts.guest')

@section('content')

    <form method="POST" action="{{ route('register') }}">
    <div class="login-container">
        <div class="login-card login-card-register">

            @csrf

            <!-- Name -->

            <x-input-label for="name" :value="__('Name')" />
            <input type="text" id="name" name="name" class="block w-full " value="" autocomplete="name" placeholder="" autofocus="autofocus" required="required">
            @error('name')
                <div class="field-error" data-error-for="name">{{ $message }}</div>
            @enderror


            <x-input-label for="username" :value="__('Username')" />
            <input type="text" id="username" name="username" class="block w-full " value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="" >

            <x-input-label for="email" :value="__('Email')" />
            <input type="text" id="email" name="email" class="block w-full " value="" autocomplete="email" placeholder="" value="{{ old('email') }}">            
            <!-- Email Address -->

            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="password">{{__('Password')}}</label>
            <input type="password" id="password" name="password" class="block w-full " value="" autocomplete="password" placeholder="" required="required">

            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <input type="password" id="password_confirmation" name="password_confirmation" class="block w-full " value="" autocomplete="password_confirmation" placeholder="" required="required">
            
            <div class="login-actions mt-2">
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                    {{ __('Already registered') }}
                </a>

                <x-oca-primary-button class="ms-4">
                    {{ __('Register') }}
                </x-oca-primary-button>
            </div>
        </div>
    </div>
    </form>
@endsection