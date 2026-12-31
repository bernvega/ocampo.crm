    <div class="modal-header">
        <h2>Datos del teléfono</h2>
    </div>
    <hr class="dark horizontal">
    <div class="mt-3 space-y-6">


        <div class="form-group">
            <label for="input-telephone">Teléfono</label>
            <div class="field-row">
                <input id="input-telephone" name="input-telephone"  class="block w-full " />
            </div>
            <div class="field-error" id="phone-error" data-error-for="telephone"></div>
        </div>

        <div class="form-group">
            <label for="input-belongs">Pertenece</label>
            <div class="field-row">
                <input id="input-belongs" name="input-belongs"  class="block w-full " />
            </div>
            <div class="field-error" id="belongs-error" data-error-for="belongs"></div>
        </div>

        <div class="form-group">
            <label for="input-observations">Observaciones</label>
            <div class="field-row">
                <input id="input-observations" name="input-observations"  class="block w-full " />
            </div>
            <div class="field-error" id="observations-error" data-error-for="observations"></div>
        </div>
       
        <div class="form-actions">
            <x-oca-primary-button id="btn-save-comment">{{ __('Save') }}</x-oca-primary-button>
            <x-nav-link-secondary-button onclick="window.Modal.close()" >{{ __('Cancel') }}</x-nav-link-secondary-button>
        </div>
    </div>
