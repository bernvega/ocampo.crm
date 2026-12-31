           <div class="exp-layout">
                <div class="exp-col">

                    <div class="exp-panel">

                        <div class="exp-panel-title">Domicilio</div>

                        <div class="exp-field">
                            <label>Calle</label>
                            <input value="{{$address->CALLE}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Colonia</label>
                            <input value="{{$address->COLONIA}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Delegación</label>
                            <input value="{{$address->DELEGACION}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Estado</label>
                            <input value="{{$address->ESTADO}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Código Postal</label>
                            <input value="{{$address->CP}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Roji</label>
                            <input value="{{$address->ROJI}}" readonly="" data-type="">
                        </div>


                    </div>
                    <div class="exp-panel">
                            <div class="table-container">
                                <div class="exp-panel-title">Emails</div>
                                <table class="table">
                                    <thead>
                                        <th class="text-left">#</th>
                                        <th class="text-left">Email</th>
                                        <th class="text-left">Pertenece</th>
                                        <th class="text-left">Fecha Alta</th>
                                    </thead>
                                    <tbody id="resultsBody">
                                        @foreach ($emails as $email )
                                            <tr>
                                                <td>{{ $email->Numero }}</td>
                                                <td>{{ $email->Email }}</td>
                                                <td>{{ $email->Nombre }}</td>
                                                <td>{{Carbon\Carbon::parse($email->EntryDt)->format('d/m/Y H:i:s')}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>                                
                            </div>

                    </div>
                </div>

                <div class="exp-col">

                    <div class="exp-panel">
                        <div class="exp-panel-title">Teléfonos</div>
                            <div class="table-container">
                                @include('accounts.partials.'.$bucket->folder.'.phones')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
