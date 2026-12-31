@extends('layouts.main')

@section('content')

    <section class="section">
    
        <div class="section-header mb-m">
            <x-oca-section-title icon="blocks">{{ __("User Roles") }}</x-oca-section-title>
            @permission('users.create')
                <x-nav-link-button href="{{route('roles.create')}}">{{ __("Add") }}</x-nav-link-button>
            @endpermission
        </div>

        <div class="card card-padding">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-left">#</th>
                        <th class="text-left">Nombre</th>
                        <th class="text-left">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($roles as $role )
                        <tr data-id="{{ $role->id }}" class="divide-y">
                            <td>{{ $loop->index+1 }}</td>
                            <td class="col-name">{{ $role->name }}</td>
                            <td class="table-actions">
                                <x-nav-link href="{{ url('roles/'.$role->id.'/edit',) }}" data-id="{{ $role->id }}">
                                    <x-icons.edit-icon></x-icons.edit-icon>
                                </x-nav-link>
                                @permission('roles.delete')
                                <x-nav-link href="#" data-id="{{ $role->id }}" class="btn-delete-field" >
                                    <x-icons.trash-icon></x-icons.trash-icon>
                                </x-nav-link>
                                @endpermission
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="flex flex-justify-center mt-m">
                {{ $roles->links('partials.custom-pagination') }}
            </div>

        </div>
    </section>        

    @section('scripts')
        @vite(['resources/js/modules/roles/roles.js'])
    @endsection

@endsection
