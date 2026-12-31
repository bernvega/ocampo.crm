           <div class="exp-layout">
                <div class="exp-col">

                    <div class="exp-panel">

                        <div class="exp-panel-title">Saldos</div>

                        <div class="exp-field">
                            <label>Saldo Actual</label>
                            <input value="$ {{number_format($client->SALDOACTUAL, 2, '.', ',')}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Saldo Mes:</label>
                            <input value="$ {{number_format($client->SALDOMES, 2, '.', ',')}}" readonly="" data-type="">
                        </div>
                        <div class="exp-field">
                            <label>Pago Descuento:</label>
                            <input value="$ {{number_format($client->PAGODESCUENTO, 2, '.', ',')}}" readonly="" data-type="">
                        </div>
                        <div class="exp-field">
                            <label>Pago Mínimo:</label>
                            <input value="$ {{number_format($client->PAGOMINIMO, 2, '.', ',')}}" readonly="" data-type="">
                        </div>
                        <div class="exp-field">
                            <label>$ Último Pago:</label>
                            <input value="$ {{number_format($client->MTOULTIMOPAGO, 2, '.', ',')}}" readonly="" data-type="">
                        </div>
                        <div class="exp-field">
                            <label>Saldo Ocampo:</label>
                            <input value="$ {{number_format($client->LIQUIDA1PAGO, 2, '.', ',')}}" readonly="" data-type="">
                        </div>

                    </div>

                </div>

                <div class="exp-col">

                    <div class="exp-panel">
                        <div class="exp-panel-title">Información financiera</div>

                        <div class="exp-field">
                            <label>Meses Vencidos:</label>
                            <input value="{{ $client->MESESVENCIDOS }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>% Descuento:</label>
                            <input value="{{number_format($client->PORCDESCUENTO, 0, '.', ',')}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Corte:</label>
                            <input value="{{ $client->CORTE }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Fecha Límite Pago:</label>
                            <input value="{{ \Carbon\Carbon::parse($client->FLPDESCUENTO)->format('d-m-Y')}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Último Pago:</label>
                            <input value="{{ \Carbon\Carbon::parse($client->MTOULTIMOPAGO)->format('d-m-Y')}}" readonly="" data-type="">
                        </div>

                    </div>

                </div>
            </div>










