@extends('layouts.main')

@section('content')


    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="plus">{{ __('Create Employee') }}</x-oca-section-title>
        </div>

        <form method="post" action="{{ route('employees.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf

            @include('employees.partials.form-post')

        </form>

    </section>

@endsection

@section('scripts')
    @vite(['resources/js/modules/employees/employees-create.js'])
@endsection
