        <div>
            <x-oca-text-input-form name="name" label="Nombre" :value="$server->name" />

        </div>
        
        <div class="form-group" >
            <label for="type">Tipo</label>
            <div class="field-row">
                <select name="type" id="type">
                    <option value="Vicidial">Vicidial</option>
                    <option value="GoAutodial">GoAutodial</option>
                    <option value="Asterisk">Asterisk</option>
                </select>
            </div>
        </div>

        <div>
            <x-oca-text-input-form name="api_user" label="Usuario API" :value="$server->api_user" />
        </div>

        <div>
            <x-oca-text-input-form name="api_password" label="Contraseña API" :value="$server->api_password" />
        </div>

        <div>
            <x-oca-text-input-validable-form name="url" icon="url" label="Url" :value="$server->url" actionlabel="Probar" />
        </div>

        <div class="form-actions">
            <x-oca-primary-button id="saveBtn" disabled>{{ __('Save') }}</x-oca-primary-button>
            <x-nav-link-secondary-button :href="route('telephony-servers')">{{ __('Cancel') }}</x-nav-link-secondary-button>
        </div>
