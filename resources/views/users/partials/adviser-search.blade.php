@foreach ($advisers as $adviser )

        <div class="card-table card-table-bg-muted mb-s">
            <div class="flex flex-1 flex-pull-extremes">
                <div class="flex flex-items-center flex-gap-m">
                    <span class="card-form-icon"><i data-lucide="user-circle"></i></span>
                    <span class="text-m">{{ $adviser->NOMBRE }}</span>
                </div>
                <div class="flex flex-1 flex-end flex-gap-m flex-items-center">
                    <span class="badge {{ ($adviser->ACTIVO) ? 'badge-success' : 'badge-error' }}"> {{ ($adviser->ACTIVO) ? 'Activo' : 'Inactivo' }}</span>
                    <button class="btn btn-primary btn-select-user" data-user="{{ $adviser->USUARIOID }}">Asignar</button>
                </div>
            </div>
        </div>    
    
@endforeach