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

        <div class="kpi-grid">

            <div class="card">
                <div class="kpi-card-header px-s pt-s">
                    <span>Gestiones</span>
                    <i data-lucide="headphones"></i>
                </div>
                <div class="kpi-card-content mb-s">
                    <div class="flex flex-vertical">
                        <span class="kpi-card-title">{{$activity->summary->gestiones}}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="kpi-card-header px-s pt-s">
                    <span>Cuentas trabajadas</span>
                    <i data-lucide="headphones"></i>
                </div>
                <div class="kpi-card-content mb-s">
                    <div class="flex flex-vertical">
                        <span class="kpi-card-title">{{$activity->summary->cuentas}}</span>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="kpi-card-header px-s pt-s">
                    <span>Contactos</span>
                    <i data-lucide="trending-up"></i>
                </div>
                <div class="kpi-card-content mb-s">
                    <div class="flex flex-vertical">
                        <span class="kpi-card-title">{{$activity->summary->contactos}}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="kpi-card-header px-s pt-s">
                    <span>Convenios</span>
                    <i data-lucide="trending-up"></i>
                </div>
                <div class="kpi-card-content mb-s">
                    <div class="flex flex-vertical">
                        <span class="kpi-card-title">{{$activity->summary->convenios}}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="kpi-card-header px-s pt-s">
                    <span>Productividad</span>
                    <i data-lucide="trending-up"></i>
                </div>
                <div class="kpi-card-content mb-s">
                    <div class="flex flex-vertical">
                        <span class="kpi-card-title">{{$activity->summary->productividad}}</span>
                    </div>
                </div>
            </div>

        </div>


        <div class="mt-m space-y-6">

                    <div class="flex flex-items-start flex-gap-l">
                        <div class="flex-1 flex flex-col">

                            <div class="card mb-m">
                                <div class="card-header">
                                    <span class="card-header-title"><i data-lucide="square-text"></i>Registro de gestiones</span>
                                    <div class="field-row">
                                        <i data-lucide="search"></i>
                                        <input type="text" id="filter_text" name="filter_text" class="block w-full @error('hire_date') is-invalid @enderror" value="" placeholder = "Filtrar gestiones..." style="min-width:300px;" />
                                        <div class="badge badge-primary hidden" id="filtered_rows_total">
                                        </div>
                                    </div>

                                </div>  

                                <div class="card-content">

                                    <div class="table-container" id="summary" style="max-height:800px;">
                                        <table class="table">
                                            <thead>
                                                <th class="text-left">#</th>
                                                <th class="text-left">Fecha Gestión</th>
                                                <th class="text-left">Tipo</th>
                                                <th class="text-left">Cliente</th>
                                                <th class="text-left">Gestión</th>
                                                <th class="text-left">Bucket</th>
                                                <th class="text-left">Dictámen</th>
                                            </thead>
                                            <tbody id="resultsBody">
                                                @foreach ($activity->managements as $comment)
                                                    <tr class="search_row">
                                                        <td>{{ $loop->index+1 }}</td>
                                                        <td class="donot-break-word">{{Carbon\Carbon::parse($comment->date)->format('H:i')}}</td>
                                                        <td>
                                                            <span class="badge @if($comment->inout == 'SALIENTE') badge-success @else badge-primary @endif">
                                                                @if($comment->inout == 'SALIENTE')
                                                                    <i data-lucide="phone-outgoing"></i>
                                                                @else
                                                                    <i data-lucide="phone-incoming"></i>
                                                                @endif
                                                            </span>
                                                        </td>
                                                        <td class="donot-break-word">{{ $comment->clientName }}</td>
                                                        <td>{{ $comment->comment }}</td>
                                                        <td class="no-break">{{ $comment->bucketName }}</td>
                                                        <td class="no-break">
                                                            @if($comment->resultCode == 'PP')
                                                                <span class="badge badge-primary">
                                                                    <i data-lucide="handshake"></i> Acuerdo
                                                                </span>
                                                            @else
                                                                {{ $comment->resultDescription }}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <button id="btnVolverArriba" class="btn-volver flex flex-horizontal flex-items-center"><i data-lucide="arrow-up"></i></button>
                                    </div>
                                </div>

                            </div>

                        </div>
                        
                        <div style="width:450px; position:sticky; top:0;">

                            <div class="card mb-m">
                                <div class="card-header">
                                    <span class="card-header-title">Jornada del día</span>
                                    <i data-lucide="clipboard-clock"></i>
                                </div>            
                                <div class="card-content">
                                    <div class="flex flex-horizontal flex-pull-extremes bottom-separator pb-s">
                                        <div class="flex flex-vertical">
                                            <span class="text-m">{{$activity->summary->firstActivity->format('H:i')}}</span>
                                        </div>
                                        <div class="flex flex-1">
                                            <div class="rounded-full bar-percentaje h-2">

                                            </div>
                                        </div>
                                        <div class="flex flex-vertical">
                                            <span class="text-m">{{$activity->summary->lastActivity->format('H:i')}}</span>
                                            <span class="text-m">Salida</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-horizontal flex-pull-extremes pt-s">
                                        <span class="text-m">Total trabajado</span>
                                        <span class="text-m">{{floor($activity->summary->workedMinutes / 60) }}h {{ $activity->summary->workedMinutes % 60 }}m</span>
                                    </div>

                                </div>
                            </div>

                            <div class="card mb-s" >
                                <div class="card-header">
                                    <span class="card-header-title">Convenios cerrados</span>
                                    <span class="pill pill-success">{{$activity->summary->convenios}}</span>
                                </div>            
                                <div class="card-content">
                                    <div class="flex flex-col flex-gap-s flex-gap-l">

                                        @foreach ($activity->agreements as $agreement)
                                            <div class="flex flex-horizontal flex-pull-extremes bottom-separator">
                                                <div class="flex flex-vertical flex-gap-m pb-s">
                                                    <span class="text-m"> <a class="text-normal text-bold" href="{{ url('accounts/'.$agreement->bucketId.'/'.$agreement->clientId) }}">{{$agreement->clientName}}</a></span>
                                                    <span class="text-success text-s">{{number_format($agreement->amount,2)}} en {{$agreement->term}} parcialidades</span>
                                                    <span class="text-muted text-s">pago inicial el {{$agreement->firstPaymentDate->format('d/M/Y')}}</span>
                                                </div>
                                                <div class="flex flex-vertical flex-items-end flex-gap-m pb-s">
                                                    <span class="text-m text-primary">{{$agreement->date->format('H:i')}}</span>
                                                    <span class="text-muted text-s">{{$agreement->bucketName}}</span>
                                                    <span class="text-muted text-s">Id {{$agreement->clientId}}</span>
                                                </div>
                                            </div>
                                            
                                            @endforeach

                                        <div class="flex flex-horizontal flex-pull-extremes">
                                            <span class="text-m">Total convenido</span>
                                            <span class="text-m">${{number_format($activity->summary->importe,2)}}</span>
                                        </div>


                                    </div>
                                </div>
                            </div>
                                                        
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
