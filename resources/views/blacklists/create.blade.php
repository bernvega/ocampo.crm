@extends('layouts.main')

@section('content')


    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="blocks">{{ __('Insert element to blacklist') }}</x-oca-section-title>
        </div>

    <div class="card card-padding">

        <form method="post" action="{{ route('blacklist.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf

            @include('blacklists.partials.form-post')

        </form>

    </div>

@endsection
