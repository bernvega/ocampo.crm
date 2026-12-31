
                    <div class="flex flex-items-start flex-gap-l">
                        <div class="flex-1 flex flex-col">

                            <div class="card mb-m">
                                <div class="card-header">
                                    <span class="card-header-title"><i data-lucide="user-round"></i>Datos personales</span>
                                </div>            

                                <div class="card-content">
                                   
                                    <div>
                                        <x-oca-text-input-form name="first_name" label="Nombre" :value="$employee->first_name" />
                                    </div>

                                    <div class="template-grid-two template-grid-two-minwidth">

                                        <div>
                                            <x-oca-text-input-form name="first_last_name" label="Apellido Paterno" :value="$employee->first_last_name" />
                                        </div>

                                        <div>
                                            <x-oca-text-input-form name="second_last_name" label="Apellido Materno" :value="$employee->second_last_name" />
                                        </div>

                                    </div>

                                    <div class="template-grid-two template-grid-two-minwidth">

                                        <div>
                                            <x-oca-text-input-form name="email" label="Email" :value="$employee->email" />
                                        </div>

                                        <div>
                                            <x-oca-text-input-form name="phone" label="Teléfono fijo" :value="$employee->phone" />
                                        </div>

                                    </div>

                                    <div class="template-grid-two template-grid-two-minwidth">

                                        <div>
                                            <x-oca-text-input-form name="mobile_phone" label="Celular" :value="$employee->mobile_phone" />
                                        </div>

                                        <div class="form-group">
                                            <label for="birthdate">Fecha de Nacimiento</label>
                                            <div class="field-row">
                                                <input type="date" id="birthdate" name="birthdate" class="block w-full @error('birthdate') is-invalid @enderror" value="{{Carbon\Carbon::parse(old('birthdate', $employee->birthdate))->format('Y-m-d') }}"/>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="template-grid-two template-grid-two-minwidth">

                                        <div>
                                            <x-oca-text-input-form name="rfc" label="Rfc" :value="$employee->rfc" />
                                        </div>

                                        <div>
                                            <x-oca-text-input-form name="curp" label="Curp" :value="$employee->curp" />
                                        </div>

                                    </div>


                                </div>

                            </div>

                            <div class="card mb-m">

                                <div class="card-header">
                                    <span class="card-header-title"><i data-lucide="file-key"></i>Datos internos</span>
                                </div>            

                                <div class="card-content">

                                    
                                    <div class="template-grid-two template-grid-two-minwidth">
                                        
                                        <div>
                                            <x-oca-text-input-form name="employee_number" label="Número de Empleado" :value="$employee->employee_number" />
                                        </div>

                                        <div class="form-group">
                                            <label for="hire_date">Fecha de contratación</label>
                                            <div class="field-row">
                                                <input type="date" id="hire_date" name="hire_date" class="block w-full @error('hire_date') is-invalid @enderror" value="{{Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d')}}"/>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="form-group">
                                        <label for="notes">Notas del usuario</label>
                                        <div class="field-row">
                                            <textarea id="notes" name="notes" class="block w-full @error('notes') is-invalid @enderror" rows=4>{{ old('notes', $employee->notes) }}</textarea>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="card mb-m">

                                <div class="card-header">
                                    <span class="card-header-title"><i data-lucide="map-pin-house"></i>Domicilio personal</span>
                                </div>            

                                <div class="card-content">
                                    <div>
                                        <x-oca-text-input-form name="street" label="Calle" :value="$employee->street" />
                                    </div>


                                    <div class="template-grid-two template-grid-two-minwidth">
                                        
                                        <div>
                                            <x-oca-text-input-form name="exterior_number" label="Número exterior" :value="$employee->exterior_number" />
                                        </div>

                                        <div>
                                            <x-oca-text-input-form name="interior_number" label="Número interior" :value="$employee->interior_number" />
                                        </div>

                                    </div>

                                    <div class="template-grid-two template-grid-two-minwidth">
                                        
                                        <div>
                                            <x-oca-text-input-form name="delegation" label="Delegación" :value="$employee->delegation" />
                                        </div>

                                        <div>
                                            <x-oca-text-input-form name="city" label="Ciudad" :value="$employee->city" />
                                        </div>

                                    </div>

                                    <div class="template-grid-two template-grid-two-minwidth">
                                        
                                        <div>
                                            <x-oca-text-input-form name="state" label="Estado" :value="$employee->state" />
                                        </div>

                                        <div>
                                            <x-oca-text-input-form name="postal_code" label="Código postal" :value="$employee->postal_code" />
                                        </div>

                                    </div>
                                                                        
                                </div>
                            </div>


                        </div>
                        
                    </div>

                    <div class="form-actions mt-s">
                        <x-oca-primary-button id="saveBtn"><i data-lucide="save-check"></i> {{ __('Save') }}</x-oca-primary-button>
                        <x-nav-link-secondary-button :href="route('employees.index')">{{ __('Cancel') }}</x-nav-link-secondary-button>
                    </div>
