@extends('layouts.main')

@section('content')

    <section class="section">

        <input type="hidden" value="{{$criteria->dateFrom->format('Y-m-d')}}" id="criteriaFrom" />
        <input type="hidden" value="{{$criteria->dateTo}}" id="criteriaTo" />
        <input type="hidden" value="{{$user->id}}" id="userid" />

        <div class="section-header mb-m">
            <x-oca-section-title icon="blocks">{{ __('User Performance') }}</x-oca-section-title>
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
                    <span>Llamadas totales</span>
                    <i data-lucide="headphones"></i>
                </div>
                <div class="kpi-card-content mb-s">
                    <div class="flex flex-vertical">
                        <span class="kpi-card-title">{{$summary->comments}}</span>
                        <span class="kpi-card-subtitle">gestiones</span>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="kpi-card-header px-s pt-s">
                    <span>Promedio diario</span>
                    <i data-lucide="trending-up"></i>
                </div>
                <div class="kpi-card-content mb-s">
                    <div class="flex flex-vertical">
                        <span class="kpi-card-title">{{$summary->dailyAverage}}</span>
                        <span class="kpi-card-subtitle">gestiones/día</span>
                    </div>
                </div>
                
            </div>
            <div class="card">
                <div class="kpi-card-header px-s pt-s">
                    <span>Promesas de pago</span>
                    <i data-lucide="handshake"></i>
                </div>
                <div class="kpi-card-content mb-s">
                    <div class="flex flex-vertical">
                        <span class="kpi-card-title">{{$summary->agreements}}</span>
                        <span class="kpi-card-subtitle">promesas totales</span>
                    </div>
                </div>                
            </div>
            <div class="card">
                <div class="kpi-card-header px-s pt-s">
                    <span>Contactos efectivos</span>
                    <i data-lucide="phone-call"></i>
                </div>
                <div class="kpi-card-content mb-s">
                    <div class="flex flex-vertical">
                        <span class="kpi-card-title">{{$summary->contacts}}</span>
                        <span class="kpi-card-subtitle">contactos</span>
                    </div>
                </div>                
            </div>
            <div class="card">
                <div class="kpi-card-header px-s pt-s">
                    <span>Productividad</span>
                    <i data-lucide="kanban"></i>
                </div>
                <div class="kpi-card-content mb-s">
                    <div class="flex flex-vertical">
                        <span class="kpi-card-title">{{$summary->productivity}}</span>
                        <span class="kpi-card-subtitle">% contactos / promesas</span>
                    </div>
                </div>                
            </div>
        </div>

        <div class="kpi-grid mt-m">
            <div class="chart-card">
                <div class="kpi-card-header">
                    <span class="text-xl">Llamadas por día</span>
                    <span><i data-lucide="chart-line"></i></span>
                </div>

                <div id="advisorActivity" >

                </div>
    
            </div>
        </div>


        <div class="kpi-grid mt-m">

            <div class="chart-card" id="advisorsummary">
                <div class="kpi-card-header pt-s pb-s">
                    <span class="text-xl">Asistencia última semana</span>
                    <span><i data-lucide="calendar"></i></span>
                </div>            
                <div style="overflow-y:scroll; max-height:400px;-ms-overflow-style: none;scrollbar-width: none;">
                @foreach ($activities->reverse() as $activity)
                        <div class="card-table mb-s">
                            <div class="flex flex-1 flex-pull-extremes">
                                <div class="flex flex-vertical flex-gap-m">
                                    <span class="text-m color-title">{{$activity->date->locale('es')->isoFormat('dddd, D MMMM')}}</span>
                                    <span class="text-m text-muted">{{$activity->firstActivity?->format('H:i')}} - {{$activity->lastActivity?->format('H:i')}}</span>
                                </div>
                                <div class="flex flex-1 flex-end flex-gap-m flex-items-center">
                                    <span class="text-s">{{Carbon\CarbonInterval::minutes($activity->workedMinutes)->cascade()->format('%Hh %Im')}}</span>
                                    <span class="badge badge-{{$activity->attendanceStatus}}">
                                        @if($activity->attendanceStatus == 'success')
                                            Completa
                                        @endif
                                        @if($activity->attendanceStatus == 'warning')
                                            Incompleta
                                        @endif
                                        @if($activity->attendanceStatus == 'danger')
                                            Faltante
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                @endforeach
                </div>

            </div>


            <div class="chart-card">
                <div class="kpi-card-header pt-s pb-s">
                    <span class="text-xl">Ranking general</span>
                    <span><i data-lucide="trophy"></i></span>
                </div>

                <div id="advisorRankingAgreements" style="overflow-y:scroll; max-height:400px;-ms-overflow-style: none;scrollbar-width: none;" >
                    @foreach ($ranking->top as $item )                    
                        <div class="card-table {{ $item->current ? 'card-table-bg-light' : '' }} mb-s">
                            <div class="flex flex-1 flex-pull-extremes">
                                <div class="flex flex-items-center flex-gap-m">
                                    <span class="pill pill-muted">#{{$item->position}}</span>
                                    <span class="text-m color-title"><a href="{{ url('users/'.$item->userId.'/performance') }}">{{$item->user}}</a></span>
                                </div>
                                <div class="flex flex-1 flex-end flex-gap-m flex-items-center">
                                    <span>{{ number_format($item->value) }}</span>                                
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if($ranking->current && !$ranking->top->contains(fn($x)=>$x->userId == $ranking->current->userId))

                        <div class="card-table card-table-bg-warning mb-s">
                            <div class="flex flex-1 flex-pull-extremes">
                                <div class="flex flex-items-center flex-gap-m">
                                    <span class="pill pill-muted">#{{ $ranking->current->position }}</span>
                                    <span class="text-m color-title">{{ $ranking->current->user }}</span>
                                </div>
                                <div class="flex flex-1 flex-end flex-gap-m flex-items-center">
                                    <span>{{ number_format($ranking->current->value) }}</span>                                
                                </div>
                            </div>
                        </div>

                    @endif


                </div>
            </div>
        </div>

        <div class="form-actions mt-s">
            <a href="{{route('users.index')}}" class = "btn btn-primary" ><i data-lucide="chevron-left"></i>{{ __('Return') }}</a>
        </div>


    </section>


@endsection

@section('scripts')

    <script>
        window.APP_URL = {!! json_encode(url('/')) !!};
        const chartOptions = @json($chart);
        const chartData = @json($chart);
    </script>

    @vite(['resources/js/modules/users/performance.js'])
@endsection
