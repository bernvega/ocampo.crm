@extends('layouts.main')

@section('content')

    <section class="section">
        <input type="hidden" id="userid" value="{{$user->id}}" />
        <input type="hidden" id="has-employee" value="{{($user->employee) ? 1 : 0}}" />

        <div class="section-header mb-m flex flex-pull-extremes">
            <x-oca-section-title icon="user-round">{{ __('Modify User') }}</x-oca-section-title>

            <details class="button-dropdown-container" name="topbar-menu">
                <summary class="secondary-dropdown" id="topbar-alerts">
                    <span>Usuario</span>
                    <i data-lucide="chevron-down" class="icon-wrap"></i>
                </summary>

                <div class="button-dropdown-menu button-dropdown-alerts">
                    
                    <div class="p-m text-m">
                        <div class="flex flex-vertical flex-gap-l text-m  mb-s"  id="employee-content">
                        @if($user->employee)
                            @include('users.partials.user-employee')
                        @else
                            <div>
                                El usuario aún no tiene un empleado asociado
                            </div>
                        
                        @endif
                        </div>


                        @if($user->employee)
                            <div>
                                <button class="btn btn-primary flex flex-items-center" id="associate-employee"><i data-lucide="user-x"></i> Desasociar</button>
                            </div>
                        @else
                            <div>
                                <button class="btn btn-primary flex flex-items-center" id="associate-employee"><i data-lucide="user-plus"></i> Asociar empleado</button>
                            </div>
                        @endif
                    </div>                        
                                            
                </div>
            </details>

        </div>

            <form method="post" action="{{ route('users.update', $user->id ) }}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @method('PUT')
            @csrf
            @include('users.partials.form-post')
            
        </form>

    </section>

@endsection

@section('scripts')
    @vite(['resources/js/modules/users/user-edit.js'])
@endsection
