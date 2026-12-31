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
                            <label>CURP/RFC:</label>
                            <input value="{{$client->CURPRFC}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>EMAIL:</label>
                            <input value="{{$client->EMAIL}}" readonly="" data-type="">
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
                            <label>Producto:</label>
                            <input value="{{ $client->PRODUCTO }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Fila:</label>
                            <input value="{{ $client->FILA }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Probabilidad:</label>
                            <input value="{{ $client->PROBABILIDAD }}" readonly="" data-type="">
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

                        <div class="exp-field">
                            <label>Empleo:</label>
                            <input value="{{$client->EMPLEO}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Familiar:</label>
                            <input value="{{$client->FAMILIAR}}" readonly="" data-type="">
                        </div>

                    </div>

                </div>
            </div>










