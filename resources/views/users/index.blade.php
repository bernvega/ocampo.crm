@extends('layouts.main')

@section('content')

    <section class="section">
    
        <div class="section-header mb-m">
            <x-oca-section-title icon="headset">{{ __("Users") }}</x-oca-section-title>
            <div class="field-row">
                <i data-lucide="search"></i>
                <form action="{{ route('users.search') }}">
                    <input type="text" id="search_text" name="search_text" class="block w-full @error('hire_date') is-invalid @enderror" value="@isset($search) {{$search}} @endisset" placeholder = "Buscar usuario..." style="min-width:300px;" />
                    <input type="submit" hidden />
                </form>
            </div>
            <x-nav-link-button href="{{route('users.create')}}">{{ __("Add") }}</x-nav-link-button>
        </div>


        <div class="card card-padding">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-left">#</th>
                        <th class="text-left">Nombre</th>
                        <th class="text-left">Usuario</th>
                        <th class="text-left">Rol</th>
                        <th class="text-left">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($users as $user )
                        <tr data-id="{{ $user->id }}" class="divide-y">
                            <td>{{ $loop->index+1 }}</td>
                            <td class="col-name">{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>
                                @foreach ($user->roles as $rol )
                                    @if($loop->index > 0)
                                    -
                                    @endif
                                    {{$rol->name}}
                                @endforeach
                            </td>
                            <td>
                                <div class="table-actions">

                                    <x-nav-link href="{{ url('users/'.$user->id.'/edit',) }}" data-id="{{ $user->id }}">
                                        <x-icons.edit-icon></x-icons.edit-icon>
                                    </x-nav-link>
                                    @permission('users.delete')
                                    <x-nav-link href="#" data-id="{{ $user->id }}" class="btn-delete-field" >
                                        <x-icons.trash-icon></x-icons.trash-icon>
                                    </x-nav-link>
                                    @endpermission
                                    <x-nav-link href="{{ url('users/'.$user->id.'/buckets') }}" data-id="{{ $user->id }}" title="Segmentos">
                                        <i data-lucide="blocks"></i>
                                    </x-nav-link>
                                    @permission('users.authorize')
                                        @if(!$user->isAuthorized())
                                        <x-nav-link href="#" data-id="{{ $user->id }}" class="btn-authorized-field" title="Autorizar">
                                            <x-icons.authorize-icon></x-icons.authorize-icon>
                                        </x-nav-link>
                                        @else
                                            <x-nav-link href="#" data-id="{{ $user->id }}" class="btn-unauthorize-field" title="Bloquear acceso">
                                                <x-icons.user-padlock-icon></x-icons.user-padlock-icon>
                                            </x-nav-link>
                                        @endif
                                    @endpermission
                                    <a class="btn btn-xs btn-primary btn-performance-field" href="{{ url('users/'.$user->id.'/performance',) }}" data-user="{{ $user->id }}" title="Desempeño">
                                        <i data-lucide="podium"></i>
                                    </a>

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="flex flex-justify-center mt-m">
                {{ $users->links('partials.custom-pagination') }}
            </div>
        </div>
    </section>        

    @section('scripts')
        @vite(['resources/js/modules/users/users.js'])
    @endsection

@endsection
