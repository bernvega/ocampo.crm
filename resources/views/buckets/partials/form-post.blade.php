                            <div>
                                <x-oca-text-input-form name="name" label="Nombre" :value="$bucket->name" />

                            </div>
                            
                            <div>
                                <x-oca-text-input-form name="description" label="Descripción" :value="$bucket->description" />

                            </div>

                            <div>
                                <x-oca-text-input-form name="titular" label="Titular" :value="$bucket->titular" />

                            </div>

                            <div>
                                <x-oca-text-input-form name="color" type="color" icon="palette" label="Color:" :value="$bucket->color" />

                            </div>

                            <div>
                                <x-oca-text-input-form name="folder" label="Carpeta" icon="folder" :value="$bucket->folder" />
                            </div>

                            <div>
                                <x-oca-text-input-validable-form name="database" icon="database" label="Base de datos" :value="$bucket->database" />
                                <div id="resultadoValidacion" style="margin:10px 0"></div>
                            </div>

                            <div class="form-actions">
                                <x-oca-primary-button id="saveBtn" disabled>{{ __('Save') }}</x-oca-primary-button>
                                <x-nav-link-secondary-button :href="route('buckets.index')">{{ __('Cancel') }}</x-nav-link-secondary-button>

                            </div>
