@extends('layouts.main')

@section('content')
    <section class="section">
    
        <div class="section-header mb-m">
            <x-oca-section-title icon="server">Servidores de Telefonía</x-oca-section-title>
            <x-nav-link-button href="{{route('telephony-servers.create')}}">{{ __("Add") }}</x-nav-link-button>
        </div>

        <div class="card card-padding" id="bloqueBusqueda">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-left">#</th>
                        <th class="text-left">Nombre</th>
                        <th class="text-left">Tipo</th>
                        <th class="text-left">Url</th>
                        <th class="text-left">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($servers as $server )
                        <tr data-id="{{ $server->id }}" class="divide-y">
                            <td>{{ $loop->index+1 }}</td>
                            <td class="col-name">{{ $server->name }}</td>
                            <td>{{ $server->type }}</td>
                            <td>{{ $server->url }}</td>
                            <td class="table-actions">
                                <x-nav-link href="{{ url('telephony-servers/'.$server->id.'/edit',) }}" data-id="{{ $server->id }}">
                                    <x-icons.edit-icon></x-icons.edit-icon>
                                </x-nav-link>
                                <x-nav-link href="#" data-id="{{ $server->id }}" class="btn-delete-field" >
                                    <x-icons.trash-icon></x-icons.trash-icon>
                                </x-nav-link>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
                

    @section('scripts')
        @vite(['resources/js/modules/telephony-servers/telephony-servers.js'])
    @endsection

@endsection
