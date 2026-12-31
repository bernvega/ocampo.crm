@extends('layouts.main')

@section('content')

    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="user-round">{{ __('Modify Role') }}</x-oca-section-title>
        </div>

            <form method="post" action="{{ route('roles.update', $role->id) }}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @method('PUT')
            @csrf

            @include('roles.partials.form-post')

        </form>

    </section>

@endsection

@section('scripts')
    @vite(['resources/js/modules/roles/roles-create.js'])
@endsection
