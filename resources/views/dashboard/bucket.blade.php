@extends('layouts.main')

@section('content')

<input
    type="hidden"
    id="datecharts"
    value="{{ $filter->dateFrom->format('Y-m-d') }}"
    data-dashboard-url="{{ route('dashboard', ['bucket' => $selectedBucket->id]) }}"
>
<div class="section-header mb-2">
        <h3 class="section-title">
        <i data-lucide="layout-dashboard"></i>
        Dashboard - <span id="monthShowed">{{ Str::ucfirst($filter->dateFrom->isoFormat('MMMM')) }}</span>
    </h3>

    <details class="button-dropdown-container is-left" name="topbar-menu">
        <summary class="user-dropdown cartera-trigger" id="topbar-alerts" data-media-type="banani-button">
            <i data-lucide="briefcase"></i>
            <span id="carteraLabel">{{ $selectedBucket->name }}</span>
            <i data-lucide="chevron-down" class="icon-wrap"></i>
        </summary>

        <div class="button-dropdown-menu button-dropdown-alerts">
            <a class="button-dropdown-alert-item btn-dropdown-item" href="{{route('dashboard')}}" data-cartera="liverpool">General</a>
            @foreach ($buckets as $bucket )
                <a class="button-dropdown-alert-item btn-dropdown-item" href="{{route('dashboard',['bucket' => $bucket->id])}}" data-cartera="liverpool">{{$bucket->name}}</a>
            @endforeach

        </div>
    </details>    


    <div class="filters-body">
        <button class="btn btn-secondary" id="previousMonthAction" >Mes anterior</button>
        <button class="btn btn-secondary" id="nextMonthAction" >Mes siguiente</button>
    </div>
    
</div>



<div class="dashboard-main-card-header">
    <h2>Metricas - {{ $bucketModel->name }}</h2>
    <i data-lucide="building" size="48"></i>
</div>

<div class="kpi-grid skeleton">
    <div class="kpi-card">
        <div class="kpi-header">
            <span class="kpi-icon"><i data-lucide="users"></i></span>
            <span class="kpi-title">Usuarios activos</span>
        </div>
        <div class="kpi-value">{{ number_format($summary->activeUsers, 0, '.', ',') }}</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-header">
            <span class="kpi-icon"><i data-lucide="file-user"></i></span>
            <span class="kpi-title">Cuentas asignadas</span>
        </div>
        <div class="kpi-value">{{ number_format($summary->assignedAccounts, 0, '.', ',') }}</div>
        @if ($summary->assignedAccounts === 0)
            <div class="kpi-trend">No hay cuentas activas en este Bucket.</div>
        @endif
    </div>

    <div class="kpi-card">
        <div class="kpi-header">
            <span class="kpi-icon"><i data-lucide="circle-dollar-sign"></i></span>
            <span class="kpi-title">Saldo que representa</span>
        </div>
        <div class="kpi-value">${{ number_format($summary->representedBalance, 2, '.', ',') }}</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-header">
            <span class="kpi-icon"><i data-lucide="hand-coins"></i></span>
            <span class="kpi-title">Pagos del periodo</span>
        </div>
        <div class="kpi-value">${{ number_format($summary->totalPayments, 2, '.', ',') }}</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-header">
            <span class="kpi-icon"><i data-lucide="briefcase-business"></i></span>
            <span class="kpi-title">Cuentas gestionadas</span>
        </div>
        <div class="kpi-value">{{ number_format($summary->managedAccounts, 0, '.', ',') }}</div>
        <div class="kpi-trend">
            {{ number_format($summary->managementPercentage(), 2, '.', ',') }}% de cobertura
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-header">
            <span class="kpi-icon"><i data-lucide="briefcase-business"></i></span>
            <span class="kpi-title">Cuentas sin gestión</span>
        </div>
        <div class="kpi-value">{{ number_format($summary->unmanagedAccounts, 0, '.', ',') }}</div>
        <div class="kpi-trend">
            {{ number_format($summary->unmanagedPercentage(), 2, '.', ',') }}% del total
        </div>
    </div>
</div>
            <div class="card mb-m mt-m">
                <div class="card-header">                
                    @if (($paymentsChart['meta']['totalPayments'] ?? 0) > 0 || ($paymentsChart['meta']['totalScheduled'] ?? 0) > 0)
                        <h4>Pagos reales y cuotas programadas por día</h4>
                    @else
                        <h4>Pagos y cuotas programadas por día</h4>
                        <p class="text-muted p-s">No hay pagos ni cuotas programadas en el periodo seleccionado.</p>
                    @endif
                </div>
                <div class="card-content">
                    @if (($paymentsChart['meta']['totalPayments'] ?? 0) > 0 || ($paymentsChart['meta']['totalScheduled'] ?? 0) > 0)
                        <div id="dailyPaymentsChart"></div>
                    @endif
                </div>
            </div>

            <div class="card mb-m">

                <div class="skeleton" id="advisorRankingCard">
                    <div class="card-header">
                        <div>
                            <h4>Ranking de asesores</h4>
                            <span class="text-s text-muted">Productividad del periodo</span>
                        </div>

                        <details class="button-dropdown-container" name="topbar-menu">
                            <summary class="user-dropdown" id="topbar-alerts" data-media-type="banani-button">
                                <span class="flex flex-items-center flex-gap-s"><i data-lucide="arrow-down-z-a"></i>Orden</span>
                                <i data-lucide="chevron-down" class="icon-wrap"></i>
                            </summary>

                            <div class="button-dropdown-menu">

                                <span class="button-dropdown-alert-item btn-dropdown-item advisorrankingmetric" data-name="negotiatedAmount">
                                    Monto Negociado
                                </span>

                                <span class="button-dropdown-alert-item btn-dropdown-item advisorrankingmetric"  data-name="agreements">
                                    Número de convenios
                                </span>

                                <span class="button-dropdown-alert-item btn-dropdown-item advisorrankingmetric" data-name="workedAccounts">
                                    Cuentas trabajadas
                                </span>

                                <span class="button-dropdown-alert-item btn-dropdown-item advisorrankingmetric" data-name="managements">
                                    Total de gestiones
                                </span>

                            </div>
                        </details>

                    </div>
                    <div class="card-content table-container" id="advisorRankingList" style="height:480px;">
                        @if ($advisorRanking->isNotEmpty())
                            <div style="overflow-x:auto;">
                                <table class="table advisor-ranking-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Asesor</th>
                                            <th class="num">Monto negociado</th>
                                            <th class="num">Convenios</th>
                                            <th class="num">Cuentas trabajadas</th>
                                            <th class="num">Gestiones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($advisorRanking as $index => $advisor)
                                            <tr
                                                class="advisor-ranking-row"
                                                data-negotiated-amount="{{ $advisor->negotiatedAmount }}"
                                                data-agreements="{{ $advisor->agreements }}"
                                                data-worked-accounts="{{ $advisor->workedAccounts }}"
                                                data-managements="{{ $advisor->managements }}"
                                                data-name="{{ $advisor->name }}"
                                            >
                                                <td><span class="pill pill-muted advisor-ranking-position">#{{ $index + 1 }}</span></td>
                                                <td>{{ $advisor->name }}</td>
                                                <td class="num {{ $advisor->negotiatedAmount == 0 ? 'advisor-ranking-row-error' : '' }}">${{ number_format($advisor->negotiatedAmount, 2) }}</td>
                                                <td class="num {{ $advisor->agreements == 0 ? 'advisor-ranking-row-error' : '' }}">{{ number_format($advisor->agreements) }}</td>
                                                <td class="num {{ $advisor->workedAccounts == 0 ? 'advisor-ranking-row-error' : '' }}">{{ number_format($advisor->workedAccounts) }}</td>
                                                <td class="num {{ $advisor->managements == 0 ? 'advisor-ranking-row-error' : '' }}">{{ number_format($advisor->managements) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted p-s">No hay actividad ni convenios registrados en el periodo seleccionado.</p>
                        @endif
                    </div>
                </div>

            </div>


@endsection

@section('scripts')

<script>
    window.dashboardPaymentsChart = @json($paymentsChart);
</script>

@vite(['resources/js/dashboard-bucket.js'])


<script>

    function refrescarIconos() {
    if (window.lucide) {
        lucide.createIcons();
    }
    }

</script>

@endsection
