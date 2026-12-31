@extends('layouts.main')

@section('content')

        <div class="section-header mb-m">
            <h3 class="section-title">
                <i data-lucide="user"></i>{{ $clientname }}
            </h3>

            <div class="topbar-actions" id="topbar-actions">

                <details class="button-dropdown-container" name="topbar-menu">
                    <summary class="dropdown-btn" id="topbar-alerts" data-media-type="banani-button">
                        <span class="notification-dot">Ingresar</span>
                        <i data-lucide="chevron-down" class="icon-wrap"></i>
                    </summary>

                    <div class="button-dropdown-menu button-dropdown-alerts">

                        <a class="button-dropdown-alert-item btn-dropdown-item" data-name="Comment">
                            Gestión
                        </a>

                        <a class="button-dropdown-alert-item btn-dropdown-item" data-name="Phone">
                            Teléfono
                        </a>

                        <a class="button-dropdown-alert-item btn-dropdown-item" data-name="Email">
                            Email
                        </a>

                    </div>
                </details>


            </div>    
        </div>

        <div id="expContenido" class="card exp-contenido">
            <!-- SUB PESTAÑAS -->
            <div class="exp-btn-subtabs">
                <button class="exp-btn-subtab active" data-tab="general"><i data-lucide="file-user"></i>Datos generales</button>

                <button class="exp-btn-subtab" data-tab="financial" ><i data-lucide="circle-dollar-sign"></i>Financiera</button>

                <button class="exp-btn-subtab" data-tab="comments" ><i data-lucide="headset"></i>Histórico de Gestiones</button>
                
                <button class="exp-btn-subtab" data-tab="agreements" ><i data-lucide="handshake"></i>Convenios</button>

                <button class="exp-btn-subtab" data-tab="payments" ><i data-lucide="banknote-check"></i>Pagos</button>

                <button class="exp-btn-subtab" data-tab="demographics" ><i data-lucide="map-pin-house"></i>Demográficos</button>

            </div>

            <!-- CONTENIDO -->
            <div class="exp-subcontenido">
                <input type="text" id="bucket" name="bucket" value="{{$bucket->id}}" hidden />
                <input type="text" id="client" name="client" value="{{$client}}" hidden />

                <div class="exp-seccion active" id="exp-seccion-data">
                </div>

            </div>
        </div>

    @section('scripts')
        @vite(['resources/js/modules/accounts/accounts.js'])
    @endsection

@endsection