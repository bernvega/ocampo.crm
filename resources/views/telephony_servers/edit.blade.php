@extends('layouts.main')

@section('content')


    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="search">{{ __('Modify Telephony Server') }}</x-oca-section-title>
        </div>


        <div class="card card-padding">

            <form method="post" action="{{route('telephony-servers.update', $server->id )}}" enctype="multipart/form-data" class="mt-6 space-y-6">
                @method('PUT')
                @csrf

                @include('telephony_servers.partials.form-post',['server' => $server])

            </form>

        </div>
    </section>

    @section('scripts')
        @vite(['resources/js/modules/telephony-servers/create.js'])
    @endsection

@endsection
