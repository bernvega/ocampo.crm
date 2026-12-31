    <div class="modal-card-header">
        <h2>Asignar usuario</h2>
    </div>
        <div class="exp-seccion active" id="user-search">
                <div class="field-row">
                    <i data-lucide="search"></i>
                    <input type="text"  id="username-search" name="username-search" class="block w-full" value="" />
                    <div class="badge badge-primary hidden" id="filtered_rows_total">
                    </div>                    
                </div>
            <div class="mt-s" style="height:350px; overflow-y:scroll;" id="user-bucket-relation-results">
                <table class="table">
                    <thead>
                        <th>#</th>
                        <th>Usuario</th>
                        <th>Acciones</th>
                    </thead>
                    <tbody id="resultsBody">
                        @foreach ($users as $user)
                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td>{{$user->name}}</td>
                                <td>
                                    <button class="btn btn-sm btn-success btn-select-user" data-user="{{$user->id}}">Asignar</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

        <div class="form-actions mt-s">
            <x-nav-link-secondary-button onclick="window.Modal.close()" >{{ __('Cancel') }}</x-nav-link-secondary-button>
        </div>
