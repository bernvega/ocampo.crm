@extends('layouts.main')

@section('content')

    <section class="section">

        <div class="section-header mb-m">
            <x-oca-section-title icon="search">Buscar cliente</x-oca-section-title>
        </div>

        <div class="card card-padding">
            <div class="search-fields">

                <x-oca-text-input name="name" icon="user" label="Nombre" />

                <x-oca-text-input name="phone" icon="phone" label="Teléfono"/>

                <x-oca-text-input name="email" icon="mail" label="Correo electrónico" />

                <div class="search-options">
                    <x-oca-input-checkbox
                        input-label="Solo cuentas activas"
                        input-name="includeinactive"
                        input-checked="yes"
                    ></x-oca-input-checkbox>
                </div>

                <div class="search-actions">
                    <button class="btn btn-primary" id="buscarBtn">Buscar</button>
                </div>

            </div>

            <div class="mt-2 table-container hidden" id="finderResults" >
                <table class="table">
                    <thead>
                        <th class="text-left">ID</th>
                        <th class="text-left">Cliente</th>
                        <th class="text-left">Estatus</th>
                        <th class="text-left">Fecha Asignación</th>
                        <th class="text-left">Cartera</th>
                        <th class="text-left">Acciones</th>
                    </thead>
                    <tbody id="resultsBody">

                    </tbody>
                </table>
            </div>

        </div>


    </section>

    @section('scripts')
        @vite(['resources/js/modules/finder/finder.js'])
    @endsection

@endsection
