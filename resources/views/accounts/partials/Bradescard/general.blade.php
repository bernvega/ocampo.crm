           <div class="exp-layout">
                <div class="exp-col">

                    <div class="exp-panel">

                        <div class="exp-panel-title">Datos del cliente</div>

                        <div class="exp-field">
                            <label>ID:</label>
                            <input value="{{$client->ID}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Nombre:</label>
                            <input value="{{$client->NOMBRE}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Cuenta:</label>
                            <input value="{{$client->CUENTA}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Tarjeta:</label>
                            <input value="{{$client->TARJETA}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Rfc:</label>
                            <input value="{{$client->RFC}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Edad:</label>
                            <input value="{{$client->EDAD}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Sexo:</label>
                            <input value="{{$client->SEXO}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Generación:</label>
                            <input value="{{$client->GENERACION}}" readonly="" data-type="">
                        </div>


                    </div>

                </div>

                <div class="exp-col">

                    <div class="exp-panel">
                        <div class="exp-panel-title">Información adicional</div>

                        <div class="exp-field">
                            <label>Estatus:</label>
                            <input value="{{ $client->ESTATUS }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Tipo Asignación:</label>
                            <input value="{{ $client->TIPOASIGNACION }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Tipo Asignación:</label>
                            <input value="{{ $client->PRODUCTO }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Cartera:</label>
                            <input value="{{ $client->CARTERA }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Antigüedad:</label>
                            <input value="{{ $client->ANTIGUEDAD }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Condicion:</label>
                            <input value="{{ $client->CONDICION }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Fecha Asignación:</label>
                            <input value="{{ \Carbon\Carbon::parse($client->FECHASIG)->format('d-m-Y')}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Última Gestión:</label>
                            <input value="{{ \Carbon\Carbon::parse($client->ULTIMAGESTION)->format('d-m-Y H:i:s')}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Próxima Gestión:</label>
                            <input value="{{ \Carbon\Carbon::parse($client->PROXGESTION)->format('d-m-Y H:i:s')}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Fecha Baja:</label>
                            <input value="{{ \Carbon\Carbon::parse($client->FECHABAJA)->format('d-m-Y H:i:s')}}" readonly="" data-type="">
                        </div>

                    </div>

                </div>
            </div>










