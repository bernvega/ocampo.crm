@extends('layouts.main')

@section('content')

<input type="hidden" id="datecharts" value="{{ \Carbon\Carbon::now()->format('Y-m-d')}}">
<div class="section-header mb-2">
    <h3 class="section-title">
        <i data-lucide="layout-dashboard"></i>
        Dashboard - <span id="monthShowed">{{ Str::ucfirst(\Carbon\Carbon::now()->isoFormat('MMMM'))}}</span>
    </h3>

    <details class="button-dropdown-container is-left" name="topbar-menu">
        <summary class="user-dropdown cartera-trigger" id="topbar-alerts" data-media-type="banani-button">
            <i data-lucide="briefcase"></i>
            <span id="carteraLabel">General</span>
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



<div class="dashboard-main-card skeleton">
    <div class="dashboard-main-card-header hidden">
        <h2>Metricas</h2>
        <i data-lucide="building" size="48"></i>
    </div>
    <hr class="dark horizontal hidden">
    <div class="dashboard-main-card-content hidden">
        <div class="dashboard-main-card-content-item">

            <div>
                <i data-lucide="component" size="48"></i>
            </div>
            <div>
                <p>Portafolios</p>
                <p>{{number_format($metrics->buckets, 0, '.', ',')}}</p>
            </div>
        </div>
        <div class="dashboard-main-card-content-item">
            <div>
                <i data-lucide="users" size="48"></i>
            </div>
            <div>
                <p>Usuarios activos</p>
                <p>{{number_format($users, 0, '.', ',')}}</p>
            </div>
        </div>
        <div class="dashboard-main-card-content-item">
            <div>
                <i data-lucide="file-user" size="48"></i>
            </div>
            <div>
                <p>Cuentas Asignadas</p>
                <p>{{number_format($metrics->accounts, 0, '.', ',')}}</p>
            </div>
        </div>
        <div class="dashboard-main-card-content-item">
            <div>
                <i data-lucide="circle-dollar-sign" size="48"></i>
            </div>
            <div>
                <p>Saldo que representa</p>
                <p>${{number_format($metrics->current_balance, 0, '.', ',')}}</p>
            </div>
        </div>
    </div>

  </div>


<div class="kpi-grid" id="kpiGrid">
</div>

<!-- GRÁFICAS -->
<div class="dashboard-grid">

    <div class="chart-big-card skeleton">
        <h4 class="hidden">Pagos por día de la semana</h4>
        <div id="totalpaymentsbybucketchart"></div>
    </div>

    <div class="chart-big-card skeleton">
        <h4 class="hidden">Convenios diarios</h4>
        <div id="chartEstatus"></div>
    </div>

</div>



@endsection
    @vite(['resources/js/dashboard-general.js'])

@section('scripts')



<script>

    function refrescarIconos() {
    if (window.lucide) {
        lucide.createIcons();
    }
    }

</script>

@endsection