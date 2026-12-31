@extends('layouts.main')

@section('content')


    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="server">{{ __('Create Telephony Server') }}</x-oca-section-title>
        </div>


    <div class="card card-padding">

        <form method="post" action="{{ route('telephony-servers.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf

            @include('telephony_servers.partials.form-post')

        </form>

        </div>
    </div>

    @section('scripts')
        @vite(['resources/js/modules/telephony-servers/create.js'])
    @endsection

@endsection
