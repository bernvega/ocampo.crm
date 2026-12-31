    <div class="modal-card-header">
        <h2>Asignar empleado</h2>
    </div>
        <div class="exp-seccion active" id="employee-search">
                <div class="field-row">
                    <i data-lucide="search"></i>
                    <input type="text"  id="employee-search" name="employee-search" class="block w-full" value="" />
                    <div class="badge badge-primary hidden" id="filtered_rows_total">
                    </div>                    
                </div>
            <div class="mt-s" style="height:350px; overflow-y:scroll;" id="user-bucket-relation-results">
                <table class="table">
                    <thead>
                        <th>#</th>
                        <th>Empleado</th>
                        <th>Acciones</th>
                    </thead>
                    <tbody id="resultsBody">
                        @foreach ($employees as $employee)
                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td>{{$employee->fullName}}</td>
                                <td>
                                    <button class="btn btn-sm btn-success btn-select-employee" data-employee="{{$employee->id}}">Asignar</button>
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
