                            <div class="card mb-m">
                                <div class="card-content">
                                   
                                    <div>
                                        <x-oca-text-input-form name="name" label="Nombre" :value="$role->name" />
                                    </div>

                                </div>

                            </div>

                            @permission('roles.permissions')

                            @php
                                $selectedPermissions = old(
                                    'permissions',
                                    $role?->permissions->pluck('id')->toArray() ?? []
                                );
                            @endphp

                            <div class="section-header mb-m">
                                <x-oca-section-title icon="user-round">{{ __('Permissions') }}</x-oca-section-title>
                            </div>

                            @foreach ($permissions->groupBy('group') as $group => $groupPermissions)

                                <details class="permission-group card mb-m"
                                    @if ($loop->first) open @endif>

                                    <summary class="card-header">
                                        <span class="flex flex-gap-s">
                                            <i data-lucide="chevron-down" class="permission-group-icon"></i> {{ $group }}
                                        </span>

                                        <span data-permission-counter class="text-s text-muted">
                                            {{ $groupPermissions->count() }}
                                        </span>
                                    </summary>

                                    <div class="card-content" data-permission-group>

                                        <div class="flex flex-items-center flex-gap-m pr-m ">
                                            <label class="checkbox  mt-xxs mb-xxs">
                                                <input type="checkbox" data-select-all>

                                                <span class="checkmark"></span>

                                                <span class="checkbox-text">
                                                    Seleccionar todos
                                                </span>

                                            </label>
                                        </div>
                                                                            
                                        @foreach ($groupPermissions as $permission)

                                                <div class="flex flex-items-center flex-gap-m pr-m">

                                                    <label class="checkbox mt-xxs mb-xxs">

                                                        <input
                                                            type="checkbox"
                                                            name="permissions[]"
                                                            value="{{ $permission->id }}"
                                                            @checked(
                                                                in_array(
                                                                    $permission->id,
                                                                    $selectedPermissions
                                                                )
                                                            )
                                                            data-permission                                                            
                                                        >

                                                        <span class="checkmark"></span>

                                                        <span class="checkbox-text">
                                                            {{ $permission->name }}
                                                        </span>

                                                    </label>

                                                </div>

                                        @endforeach

                                    </div>

                                </details>

                            @endforeach
                            
                            @endpermission

                            <div class="form-actions mt-s">
                                @permission(Route::currentRouteName())
                                <x-oca-primary-button id="saveBtn">{{ __('Save') }}</x-oca-primary-button>
                                @endpermission
                                <x-nav-link-secondary-button :href="route('roles.index')">{{ __('Cancel') }}</x-nav-link-secondary-button>
                            </div>


                            

