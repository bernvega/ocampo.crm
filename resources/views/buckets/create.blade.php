@extends('layouts.main')

@section('content')


    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="blocks">{{ __('Create Bucket') }}</x-oca-section-title>
        </div>


        <div class="card card-padding">

            <form method="post" action="{{ route('buckets.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                @csrf

                @include('buckets.partials.form-post')

            </form>

        </div>
    </section>

    @section('scripts')
        @vite(['resources/js/modules/buckets/buckets-create.js'])
    @endsection

@endsection
