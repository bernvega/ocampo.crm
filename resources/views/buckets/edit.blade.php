@extends('layouts.main')

@section('content')


    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="blocks">{{ __('Modify Bucket') }}</x-oca-section-title>
        </div>


        <div class="card card-padding">

            <form method="post" action="{{route('buckets.update', $bucket->id )}}" enctype="multipart/form-data" class="mt-6 space-y-6">
                @method('PUT')
                @csrf
                @include('buckets.partials.form-post',['bucket' => $bucket])
            </form>

        </div>
    </section>

    @section('scripts')
        @vite(['resources/js/modules/buckets/buckets-create.js'])
    @endsection

@endsection
