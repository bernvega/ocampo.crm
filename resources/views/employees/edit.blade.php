@extends('layouts.main')

@section('content')


    <section class="section">
        <input type="hidden" id="employeid" value="{{$employee->id}}" />
        <input type="hidden" id="has-user" value="{{($employee->user) ? 1 : 0}}" />
        <div class="section-header mb-m">
            <x-oca-section-title icon="blocks">{{ __('Modify Employee') }}</x-oca-section-title>
        </div>

        <div class="card-form mb-s flex flex-pull-extremes">
            <div class="flex flex-gap-m">
                <span class="card-form-icon"><i data-lucide="user"></i></span>
                <div class="flex flex-vertical card-form-content">
                    <span>Editar empleado</span>
                    <span class="card-form-content text-muted">{{$employee->full_name}}</span>
                </div>
                <div class="flex-end flex-horizontal">
                    <div class="flex flex-horizontal previous-separator">
                        <span class="card-form-content text-muted">Estatus actual:</span>  
                        <span class="badge {{$employee->status=='Active' ? 'badge-success' : 'badge-danger'}}"><i data-lucide="circle-check-big"></i>{{$employee->status=='Active' ? 'Activo' : 'Inactivo'}}</span>
                    </div>                
                </div>
            </div>

            <details class="button-dropdown-container" name="topbar-menu">
                <summary class="secondary-dropdown" id="topbar-alerts">
                    <span>Usuario</span>
                    <i data-lucide="chevron-down" class="icon-wrap"></i>
                </summary>

                <div class="button-dropdown-menu button-dropdown-alerts">
                    
                    <div class="p-m text-m">
                        <div class="flex flex-vertical flex-gap-l text-m  mb-s"  id="user-content">
                        @if($employee->user)
                            @include('employees.partials.employee-user')
                        @else
                            <div>
                                El empleado aún no tiene usuario asociado
                            </div>
                        @endif
                        </div>


                        @if($employee->user)                        
                            <div>
                                <button class="btn btn-primary flex flex-items-center" id="asociate-user"><i data-lucide="user-x"></i> Desasociar</button>
                            </div>
                        @else
                            <div>
                                <button class="btn btn-primary flex flex-items-center" id="asociate-user"><i data-lucide="user-plus"></i> Asociar usuario</button>
                            </div>
                        @endif
                    </div>                        
                </div>
            </details>

        </div>

        <form method="post" action="{{route('employees.update', $employee->id )}}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @method('PUT')
            @csrf
            @include('employees.partials.form-post',['employee' => $employee])
        </form>

    </section>

@endsection

@section('scripts')
    @vite(['resources/js/modules/employees/employees-create.js'])
@endsection
