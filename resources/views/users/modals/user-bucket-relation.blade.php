    <div class="modal-card-header">
        <h2>Asignar portafoio</h2>
        <p class="modal-header-subtitle">{{ $bucket->description }}</p>
    </div>
    <div>

        <div class="exp-btn-subtabs mt-m">
            <button class="exp-btn-subtab active" data-tab="bucket-search" data-results="user-bucket-search-results" ><i data-lucide="search"></i>Asignar existente</button>
            <button class="exp-btn-subtab" data-tab="bucket-new" data-results="user-bucket-new"><i data-lucide="plus"></i>Nuevo asesor</button>
        </div>

        <div class="exp-seccion active" id="bucket-search">
            <div style="display:grid;grid-template-columns:1fr 100px;">
                <div class="field-row">
                    <i data-lucide="search"></i>
                    <input type="text"  id="username-search" name="username-search" class="block w-full" value="" />
                </div>
                <button class="btn btn-sm btn-secondary" id="user-bucket-relation-btn"><i data-lucide="search"></i>Buscar</button>

            </div>
            <div class="mt-s" style="height:300px; overflow-y:scroll;" id="user-bucket-relation-results">

            </div>

        </div>

        <div class="exp-seccion" id="bucket-new">
            <div class="section-header">
                <div class="flex flex-vertical">
                    <button class="btn btn-sm btn-primary" id="blacklist-delete-btn"><i data-lucide="plus-circle"></i>Ejecurar alta</button>
                </div>                
            </div>
            <div class="mt-s" style="height:300px;" id="user-bucket-relation-new">

            </div>

        </div>


        <div class="form-actions mt-s">
            <button id="btn-save-user-bucket" class = "btn btn-primary" disabled >
                {{ __('Save') }}
            </button>
            <x-nav-link-secondary-button onclick="window.Modal.close()" >{{ __('Cancel') }}</x-nav-link-secondary-button>
        </div>
    </div>
