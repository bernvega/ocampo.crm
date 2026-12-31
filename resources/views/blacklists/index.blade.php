@extends('layouts.main')

@section('content')
    <section class="section">
    
        <div class="section-header mb-m">
            <x-oca-section-title icon="circle-minus">Blacklist</x-oca-section-title>

            @permission('blacklist.create')
            <x-nav-link-button href="{{route('blacklist.create')}}">{{ __("Add") }}</x-nav-link-button>
            @endpermission
        </div>

        <div class="card card-padding">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-left">#</th>
                        <th class="text-left">Tipo</th>
                        <th class="text-left">Teléfono/Cuenta</th>
                        <th class="text-left">Comentario del usuario</th>
                        <th class="text-left">Fecha de alta</th>
                        <th class="text-left">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($blacklists as $blacklist)
                        <tr data-id="{{ $blacklist->id }}" class="divide-y">
                            <td>{{ $loop->index+1 }}</td>
                            <td class="col-name"><span class="badge {{ $blacklist->type == 'phone' ? 'badge-primary' : 'badge-warning' }}"><i data-lucide="{{ $blacklist->type == 'phone' ? 'phone' : 'app-window' }}"></i>{{ $blacklist->type == 'phone' ? 'Teléfono' : 'Cuenta' }}</span></td>
                            <td>{{ $blacklist->value }}</td>
                            <td>{{ $blacklist->comments }}</td>
                            <td>{{ $blacklist->created_at }}</td>
                            <td class="table-actions">
                                <x-nav-link href="{{ url('blacklist/'.$blacklist->id.'/edit',) }}" data-id="{{ $blacklist->id }}">
                                    <x-icons.play-icon></x-icons.play-icon>
                                </x-nav-link>
                                <x-nav-link href="#" data-id="{{ $blacklist->id }}" class="btn-delete-field" >
                                    <x-icons.trash-icon></x-icons.trash-icon>
                                </x-nav-link>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
                

@endsection
