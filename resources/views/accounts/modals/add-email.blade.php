    <div class="modal-header">
        <h2>Datos del email</h2>
    </div>
    <hr class="dark horizontal">
    <div class="mt-3 space-y-6">


        <div class="form-group">
            <label for="input-email">Email</label>
            <div class="field-row">
                <input id="input-email" name="input-email"  class="block w-full " />
            </div>
            <div class="field-error" id="email-error" data-error-for="email"></div>
        </div>

        <div class="form-group">
            <label for="input-name">Nombre</label>
            <div class="field-row">
                <input id="input-name" name="input-name"  class="block w-full " />
            </div>
            <div class="field-error" id="name-error" data-error-for="name"></div>
        </div>

        <div class="form-group">
            <label for="input-comment">Comentario</label>
            <div class="field-row">
                <input id="input-comment" name="input-comment"  class="block w-full " />
            </div>
            <div class="field-error" id="comment-error" data-error-for="comment"></div>
        </div>
       
        <div class="form-actions">
            <x-oca-primary-button id="btn-save-comment">{{ __('Save') }}</x-oca-primary-button>
            <x-nav-link-secondary-button onclick="window.Modal.close()" >{{ __('Cancel') }}</x-nav-link-secondary-button>
        </div>
    </div>
