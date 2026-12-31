@extends('layouts.main')

@section('content')


    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="circle-minus">Blacklist - {{ __('Execute actions') }}</x-oca-section-title>
        </div>


        <div class="card-form">
            <span class="card-form-icon"><i data-lucide="phone"></i></span>
            <div class="flex flex-vertical card-form-content">
                <span class="badge {{$blacklist->type == 'phone' ? 'badge-primary' : 'badge-warning'}}"><i data-lucide="{{ $blacklist->type == 'phone' ? 'phone' : 'app-window' }}"></i>{{$blacklist->type == 'phone' ? 'Teléfono' : 'Cuenta'}}</span>
                <span class="card-form-content">{{$blacklist->value}}</span>
            </div>
            <div class="flex-horizontal grid3 ">
                <div class="flex flex-vertical previous-separator card-form-content-secondary">
                    <span class="card-form-content-secondary-light">Comentario</span>
                    <span>{{$blacklist->comments}}</span>
                </div>                
                <div class="flex flex-vertical card-form-content-secondary">
                    <span class="card-form-content-secondary-light">Fecha alta</span>
                    <span>{{ Carbon\Carbon::parse($blacklist->created_at)->format('d/m/Y')}}</span>
                </div>                
                <div class="flex flex-vertical card-form-content-secondary">
                    <span class="card-form-content-secondary-light">Registrado por</span>
                    <span>{{$blacklist->name}}</span>
                </div>                
            </div>
        </div>

        <!-- SUB PESTAÑAS -->
        <div class="exp-btn-subtabs mt-2">
            <button class="exp-btn-subtab active" data-tab="bucket-search" data-results="blacklist-search-results" ><i data-lucide="search"></i>Buscar en portafolios</button>
            <button class="exp-btn-subtab" data-tab="bucket-delete" data-results="blacklist-search-results"><i data-lucide="trash-2"></i>Eliminar de portafolios</button>
            @if($blacklist->type == 'phone')
                <button class="exp-btn-subtab" data-tab="server-search" data-results="server-search-results"><i data-lucide="database-search"></i>Buscar en pbx</button>
                <button class="exp-btn-subtab" data-tab="server-delete" data-results="server-search-results"><i data-lucide="database-x"></i>Eliminar de pbx</button>
            @endif
        </div>

        <div class="exp-seccion active" id="bucket-search">
            <div class="section-header">
                <div class="flex flex-vertical card-form-content-secondary">
                    <span>Buscar en todos los portafolios</span>
                    <span class="card-form-content-secondary-light">Consulta si {{$blacklist->type == 'phone' ? 'el teléfono' : 'la cuenta'}} <strong>{{$blacklist->value}}</strong> existe en algún portafolio</span>
                </div>                
                @permission('blacklist.finder-server')
                <button class="btn btn-sm btn-primary" id="blacklist-search-btn"><i data-lucide="search"></i>Ejecutar búsqueda</button>
                @endpermission
            </div>
        </div>

        <div class="exp-seccion" id="bucket-delete">
            <div class="section-header">
                <div class="flex flex-vertical card-form-content-secondary">
                    <span>Eliminar de todos los portafolios</span>
                    <span class="card-form-content-secondary-light">Esta acción eliminará {{$blacklist->type == 'phone' ? 'el teléfono' : 'la cuenta'}} <strong>{{$blacklist->value}}</strong> de cada portafolio. <strong>Esta operación no se puede deshacer.</strong></span>
                </div>                
                @permission('blacklist.delete-server')
                <button class="btn btn-sm btn-danger" id="blacklist-delete-btn"><i data-lucide="trash-2"></i>Ejecutar eliminación</button>
                @endpermission
            </div>
        </div>

        <div class="exp-seccion" id="server-search">
            <div class="section-header">
                <div class="flex flex-vertical card-form-content-secondary">
                    <span>Buscar en todos los PBX</span>
                    <span class="card-form-content-secondary-light">Consulta si {{$blacklist->type == 'phone' ? 'el teléfono' : 'la cuenta'}} <strong>{{$blacklist->value}}</strong> existe y está activo en una campaña</span>
                </div>
                @permission('blacklist.finder-pbx')
                <button class="btn btn-sm btn-primary" id="pbx-search-btn"><i data-lucide="search"></i>Ejecutar búsqueda</button>
                @endpermission
                
            </div>
        </div>

        <div class="exp-seccion" id="server-delete">
            <div class="section-header">
                <div class="flex flex-vertical card-form-content-secondary">
                    <span>Eliminar de todos los servidores de telefonía</span>
                    <span class="card-form-content-secondary-light">Esta acción eliminará {{$blacklist->type == 'phone' ? 'el teléfono' : 'la cuenta'}} <strong>{{$blacklist->value}}</strong> de cada servidor de telefonía. <strong>Esta operación no se puede deshacer.</strong></span>
                </div>                
                @permission('blacklist.delete-pbx')
                <button class="btn btn-sm btn-danger" id="pbx-delete-btn"><i data-lucide="trash-2"></i>Ejecutar eliminación</button>
                @endpermission
            </div>
        </div>

        <div id="blacklist-search-results" class="card exp-contenido mt-1 hidden" >

            <div class="card-header">
                <span class="card-header-title"><i data-lucide="search"></i>Resultado de la búsqueda</span>
            </div>            

            <div class="exp-subcontenido mt-1 mb-xs">
                <div class="section-header pl-ss">
                    <div class="flex flex-gap2 card-form-content-secondary">
                        <span class="badge badge-success"><i data-lucide="circle-check-big"></i><span id="blfound">0</span> portafolios con coindicencias</span>
                        <span class="badge badge-muted"><i data-lucide="circle-minus"></i><span id="blnotfound">0</span> sin coincidencias</span>
                        <span class="badge badge-primary"><i data-lucide="server"></i><span id="blbuckets">0</span> coincidencias encontradas</span>
                    </div>                
                </div>
            </div>

            <!-- CONTENIDO -->
            <div class="exp-subcontenido">
                <div class="exp-seccion active" id="general">
                    <div class="table-container" id="finderResults" >
                        <table class="table">
                            <thead>
                                <th class="text-left">Portafolio</th>
                                <th class="text-left">Detalle</th>
                                <th class="text-left">Estatus</th>
                                <th class="text-left">Acciones</th>
                            </thead>
                            <tbody id="buckets-results">
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>

        <div id="server-search-results" class="card exp-contenido mt-1 hidden" >

            <div class="card-header">
                <span class="card-header-title"><i data-lucide="search"></i>Resultado de la búsqueda</span>
            </div>            

            <div class="exp-seccion">
                <div class="section-header pl-ss">
                    <div class="flex flex-gap2 card-form-content-secondary">
                        <span class="badge badge-success"><i data-lucide="circle-check-big"></i>3 portafolios con coindicencias</span>
                        <span class="badge badge-muted"><i data-lucide="circle-minus"></i>2 sin coincidencias</span>
                        <span class="badge badge-primary"><i data-lucide="server"></i>7 portafolios revisados</span>
                    </div>                
                </div>
            </div>

            <!-- CONTENIDO -->
            <div class="exp-subcontenido">
                <input type="text" id="value" name="value" value="{{$blacklist->value}}" hidden />
                <input type="text" id="type" name="type" value="{{$blacklist->type}}" hidden />
                <input type="text" id="blacklist" name="blacklist" value="{{$blacklist->id}}" hidden />

                <div class="exp-seccion active" id="general">
                    <div class="table-container" id="finderResults" >
                        <table class="table">
                            <thead>
                                <th class="text-left">#</th>
                                <th class="text-left">Estatus</th>
                                <th class="text-left">Campaña</th>
                                <th class="text-left">Número de lista</th>
                                <th class="text-left">Servidor</th>
                            </thead>    
                            <tbody id="pbx-results">
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
        
    </section>

    @section('scripts')
        @vite(['resources/js/modules/blacklist/actions.js'])
    @endsection

@endsection
