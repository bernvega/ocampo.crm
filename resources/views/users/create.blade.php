@extends('layouts.main')

@section('content')

    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="user-round">{{ __('Create User') }}</x-oca-section-title>
        </div>

            <form method="post" action="{{ route('users.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf

            @include('users.partials.form-post')

        </form>

    </section>

@endsection

@section('scripts')
    @vite(['resources/js/modules/users/users-create.js'])
@endsection
