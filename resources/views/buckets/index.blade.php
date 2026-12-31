@extends('layouts.main')

@section('content')

    <section class="section">
    
        <div class="section-header mb-m">
            <x-oca-section-title icon="blocks">Portafolios</x-oca-section-title>
            <x-nav-link-button href="{{route('buckets.create')}}">{{ __("Add") }}</x-nav-link-button>
        </div>

        <div class="card card-padding">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-left">#</th>
                        <th class="text-left">Bucket</th>
                        <th class="text-left">Descripción</th>
                        <th class="text-left">Titular</th>
                        <th class="text-left">Color</th>
                        <th class="text-left">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($buckets as $bucket )
                        <tr data-id="{{ $bucket->id }}" class="divide-y">
                            <td>{{ $loop->index+1 }}</td>
                            <td class="col-name">{{ $bucket->name }}</td>
                            <td>{{ $bucket->description }}</td>
                            <td>{{ $bucket->titular }}</td>
                            <td style="color:{{ $bucket->color }}">{{ $bucket->name }}</td>
                            <td class="table-actions">
                                <x-nav-link href="{{ url('buckets/'.$bucket->id.'/edit',) }}" data-id="{{ $bucket->id }}">
                                    <x-icons.edit-icon></x-icons.edit-icon>
                                </x-nav-link>
                                <x-nav-link href="#" data-id="{{ $bucket->id }}" class="btn-delete-field" >
                                    <x-icons.trash-icon></x-icons.trash-icon>
                                </x-nav-link>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>        

    @section('scripts')
        @vite(['resources/js/modules/buckets/buckets.js'])
    @endsection

@endsection
