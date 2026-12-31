    <div class="modal-header">
        <h2>Datos de la gestión</h2>
    </div>
    <hr class="dark horizontal">
    <div class="mt-3 space-y-6">

        <div class="form-group" >
            <label for="type">Código de Acción</label>
            <div class="field-row">
                <select name="actioncode" id="actioncode-dropdown">
                    <option value="">Seleccione...</option>
                    @foreach ($actioncodes as $actioncode )
                        <option value="{{$actioncode->CLAVE}}">{{$actioncode->DESCRIBE}}</option>
                    @endforeach
                </select>
            </div>
            <div class="field-error" id="ca-error" data-error-for="ca"></div>
        </div>


        <div class="form-group" >
            <label for="type">Código de Resultado</label>
            <div class="field-row">
                <select disabled name="resultcode" id="resultcode-dropdown">
                    <option value=""></option>
                </select>
            </div>
            <div class="field-error" id="cr-error" data-error-for="cr"></div>
        </div>

    
        <div class="form-group">
            <label for="input-comment">Gestión</label>
            <div class="field-row">
                <textarea id="input-comment" name="input-comment"  class="block w-full " rows="4" ></textarea>
            </div>
            <div class="field-error" id="comment-error" data-error-for="comment"></div>
        </div>

        <div class="form-group" >
            <label for="type">Color</label>
            <div class="field-row">
                <select name="comment-color" id="color-dropdown">
                    <option value="">Sin Color</option>
                    @foreach ($colors as $color )
                        <option value="{{$color->ID}}">{{$color->DESCRIPCION}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="form-actions">
            <x-oca-primary-button id="btn-save-comment">{{ __('Save') }}</x-oca-primary-button>
            <x-nav-link-secondary-button onclick="window.Modal.close()" >{{ __('Cancel') }}</x-nav-link-secondary-button>
        </div>
    </div>
