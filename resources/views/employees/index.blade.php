@extends('layouts.main')

@section('content')

    <section class="section">
    
        <div class="section-header mb-m">
            <x-oca-section-title icon="headset">{{ __("Employees") }}</x-oca-section-title>
            <div class="field-row">
                <i data-lucide="search"></i>
                <form action="{{ route('employees.search') }}">
                    <input type="text" id="search_text" name="search_text" class="block w-full @error('hire_date') is-invalid @enderror" value="@isset($search) {{$search}} @endisset" placeholder = "Buscar usuario..." style="min-width:300px;" />
                    <input type="submit" hidden />
                </form>
            </div>

            <x-nav-link-button href="{{route('employees.create')}}">{{ __("Add") }}</x-nav-link-button>
        </div>

        <div class="card card-padding">            
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-left">#</th>
                        <th class="text-left">Empleado</th>
                        <th class="text-left">Número empleado</th>
                        <th class="text-left">Fecha de Alta</th>
                        <th class="text-left">Teléfono(s)</th>
                        <th class="text-left">Acciones</th>
                    </tr>
                </thead>

                <tbody id="employees-results">
                    @foreach ($employees as $employee )
                        <tr data-id="{{ $employee->id }}" class="divide-y">
                            <td>{{ $loop->index+1 }}</td>
                            <td>
                                <div class="flex flex-vertical flex-gap-s">
                                    <div class="col-name">
                                        {{ $employee->full_name }}
                                    </div>
                                    <div class="text-s text-muted">
                                        {{ $employee->email }}
                                    </div>

                                </div>
                            </td>
                            <td>
                                {{ $employee->employee_number }}
                            </td>
                            <td>{{Carbon\Carbon::parse($employee->hire_date)->format('d/m/Y')}}</td>
                            <td>
                                <div class="flex flex-horizontal flex-gap-l">
                                    <div class="flex flex-items-center flex-gap-s">
                                        <i data-lucide="smartphone"></i> {{ $employee->mobile_phone }}
                                    </div>
                                    @if($employee->phone != '')
                                    <div class="flex flex-items-center flex-gap-s">
                                        <i data-lucide="phone"></i> {{ $employee->phone }}
                                    </div>
                                    @endif

                                </div>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <x-nav-link href="{{ url('employees/'.$employee->id.'/edit') }}" data-id="{{ $employee->id }}" title="Editar">
                                        <x-icons.edit-icon></x-icons.edit-icon>
                                    </x-nav-link>
                                    <x-nav-link href="#" data-id="{{ $employee->id }}" class="btn-delete-field" title="Eliminar" >
                                        <x-icons.trash-icon></x-icons.trash-icon>
                                    </x-nav-link>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex flex-justify-center mt-m">
                {{ $employees->links('partials.custom-pagination') }}
            </div>

        </div>
    </section>        

    @section('scripts')
        @vite(['resources/js/modules/employees/employees.js'])
    @endsection

@endsection
