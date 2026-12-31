@extends('layouts.main')

@section('content')

    <input type="hidden" value="{{$user->id}}" id="userid" />

    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="blocks">{{ __('Daily Activity') }}</x-oca-section-title>
            <div class="flex flex-horizontal flex-gap-s">
                <a href="{{ route('users.dailysummary', [ 'user' => $user->id, 'date' => $activity->date->addDays(-1)->format('Y-m-d')])}}" class="btn btn-sm btn-secondary" id="previousMonthAction" ><i data-lucide="arrow-left"></i></a>
                <div class="field-row">
                    <input type="date" id="date" name="date" class="block w-full " value="{{$activity->date->format('Y-m-d')}}">
                </div>                
                <a href="{{ route('users.dailysummary', [ 'user' => $user->id, 'date' => $activity->date->addDays(1)->format('Y-m-d')])}}" class="btn btn-sm btn-secondary" id="previousMonthAction" ><i data-lucide="arrow-right"></i></a>
            </div>
        </div>

        <div class="card-form mb-s flex flex-pull-extremes">
            <div class="flex flex-gap-m">
                <span class="card-form-icon"><i data-lucide="user"></i></span>
                <div class="flex flex-vertical card-form-content">
                    <span>Editar asesor</span>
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

        <div class="flex flex-justify-center">
            <div class="card-form flex flex-vertical flex-items-center" style="min-width:600px">
                <div class="dialog-icon-sm dialog-icon-danger mt-m">
                    <i data-lucide="info"></i>
                </div>

                <h3 class="section-title">
                    Sin información
                </h3>

                <div class="text-m text-muted">
                    El asesor no trabajó el día de hoy.
                </div>

                <div class="mb-m mt-m">
                    <a href="{{ url('users/'.$user->id.'/performance') }}" class="btn btn-primary">Ir al dashboard</a>
                </div>

            </div>
        </div>

    </section>


@endsection

@section('scripts')

    <script>
        window.APP_URL = {!! json_encode(url('/')) !!};
    </script>

    @vite(['resources/js/modules/users/daily-summary.js'])
@endsection
