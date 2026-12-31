@extends('layouts.main')

@section('content')


    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="blocks">{{ __('Assigned buckets') }}</x-oca-section-title>
        </div>

        <div class="card-form mb-s flex flex-pull-extremes">
            <div class="flex flex-gap-m">
                <span class="card-form-icon"><i data-lucide="user"></i></span>
                <div class="flex flex-vertical card-form-content">
                    <span>Editar usuario</span>
                    <span class="card-form-content text-muted">{{$user->name}}</span>
                </div>
                <div class="flex-end flex-horizontal">
                    <div class="flex flex-horizontal previous-separator ">
                        <span class="card-form-content text-muted">Estatus actual:</span>  
                        <span class="badge {{$user->active ? 'badge-success' : 'badge-danger'}}"><i data-lucide="circle-check-big"></i>Activo</span>
                    </div>                
                </div>
            </div>
            <div class="flex flex-gap-s pr-s">
                <a class="btn btn-sm btn-primary" href="{{ url('users/'.$user->id.'/edit') }}" data-user="{{ $user->id }}" title="Modificar">
                    <i data-lucide="edit"></i>
                </a>
                <a class="btn btn-sm btn-primary" href="{{ url('users/'.$user->id.'/buckets') }}" data-user="{{ $user->id }}" title="Buckets">
                    <i data-lucide="blocks"></i>
                </a>
                <a class="btn btn-sm btn-primary" href="{{ url('users/'.$user->id.'/performance',) }}" data-user="{{ $user->id }}" title="Desempeño">
                    <i data-lucide="podium"></i>
                </a>
            </div>
        </div>

        <div class="card card-padding">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-left">#</th>
                        <th class="text-left">Portafolio</th>
                        <th class="text-left">Producto</th>
                        <th class="text-left">Tipo de Acceso</th>
                        <th class="text-left">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    
                    @foreach ($assignments as $assignment)
                        <tr data-id="{{ $assignment->id }}" class="divide-y">
                            <td>{{ $loop->index+1 }}</td>
                            <td>{{ $assignment->name }}</td>
                            <td>{{ $assignment->description }}</td>
                            <td data-content="status">
                                <span class="badge {{ $assignment->assigned ? 'badge-success' : 'badge-muted' }}" data-user="{{$user->id}}"><i data-lucide="{{ $assignment->assigned ? 'lock-keyhole-open' : 'lock-keyhole' }}"></i>{{ $assignment->assigned ? 'Con acceso' : 'Sin Acceso' }}</span>
                            </td>
                            <td>
                                <a class="btn-assign-bucket" href="#" data-bucket="{{$assignment->id}}" data-user="{{$user->id}}">
                                    <i data-lucide="user-lock"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                
                </tbody>
            </table>
        </div>

        <div class="form-actions mt-s">
            <a href="{{route('users.index')}}" class = "btn btn-primary" ><i data-lucide="chevron-left"></i>{{ __('Return') }}</a>
        </div>


    </section>


@endsection

@section('scripts')
    @vite(['resources/js/modules/users/user-buckets.js'])
@endsection
