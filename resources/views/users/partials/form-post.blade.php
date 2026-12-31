                            @php
                                $selectedRoles = old(
                                    'roles',
                                    $user?->roles->pluck('id')->toArray() ?? []
                                );
                            @endphp

                            <div class="card mb-m">
                                <div class="card-content">
                                   
                                    <div>
                                        <x-oca-text-input-form name="name" label="Nombre" :value="$user->name" />
                                    </div>

                                    <div>
                                        <x-oca-text-input-form name="username" label="Nombre de Usuario" :value="$user->username" />
                                    </div>

                                    <div>
                                        <x-oca-text-input-form name="email" label="Email" :value="$user->email" />
                                    </div>

                                    <div class="template-grid-two template-grid-two-minwidth">
    
                                        <div>
                                            <div class="form-group">
                                                <label for="nombreCartera">Contraseña</label>
                                                <div class="field-row">
                                                        <input type="password" id="password" name="password" class="block w-full" >
                                                </div>
                                                @error('password')
                                                    <div class="field-error" id="password-error" data-error-for="comments">{{ $message }}</div>
                                                @enderror
    
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <div class="form-group">
                                                <label for="password_confirmation">Confirmar contraseña</label>
                                                <div class="field-row">
                                                    <input type="password" id="password_confirmation" name="password_confirmation" class="block w-full">
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <x-oca-input-checkbox input-label="Autorizar acceso" input-name="authorized" input-checked="{{($user->isAuthorized()) ? 'yes' : 'no'}}" class="mt-xxs mb-xxs"></x-oca-input-checkbox>

                                </div>

                            </div>

                            <div class="card mb-m">
                                <div class="card-header">
                                    <span class="card-header-title"><i data-lucide="lock"></i>Asignar Roles</span>
                                </div>

                                <div class="card-content flex flex-horizontal">
                                    @foreach ($roles as $role )

                                        <div class="card-table card-table-bg-muted">

                                            <div class="flex flex-items-center flex-gap-m pr-m">

                                                <label class="checkbox mt-xxs mb-xxs">
                                                    <input
                                                        type="checkbox"
                                                        name="roles[]"
                                                        value="{{ $role->id }}"
                                                        @checked(in_array($role->id, $selectedRoles))
                                                    >

                                                    <span class="checkmark"></span>

                                                    <span class="checkbox-text">
                                                        {{ $role->name }}
                                                    </span>

                                                </label>

                                            </div>

                                        </div>

                                    @endforeach
                                </div>

                            </div>

                            <div class="form-actions mt-s">
                                <x-oca-primary-button id="saveBtn">{{ __('Save') }}</x-oca-primary-button>
                                <x-nav-link-secondary-button :href="route('users.index')">{{ __('Cancel') }}</x-nav-link-secondary-button>
                            </div>
                            

