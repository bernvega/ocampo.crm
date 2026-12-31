           <div class="exp-layout">
                <div class="exp-col">

                    <div class="exp-panel">

                        <div class="exp-panel-title">Saldos</div>

                        <div class="exp-field">
                            <label>Saldo Abogado</label>
                            <input value="$ {{number_format($client->SALDOABOGADO, 2, '.', ',')}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Saldo Disposición:</label>
                            <input value="$ {{number_format($client->SALDODISPOSICION, 2, '.', ',')}}" readonly="" data-type="">
                        </div>
                        <div class="exp-field">
                            <label>Pago Actual:</label>
                            <input value="$ {{number_format($client->SALDOACTUAL, 2, '.', ',')}}" readonly="" data-type="">
                        </div>
                        <div class="exp-field">
                            <label>$ Último Pago:</label>
                            <input value="$ {{number_format($client->MTULTIMOPAGO, 2, '.', ',')}}" readonly="" data-type="">
                        </div>
                        <div class="exp-field">
                            <label>Bucket 120:</label>
                            <input value="$ {{number_format($client->BUCKET120, 2, '.', ',')}}" readonly="" data-type="">
                        </div>
                        <div class="exp-field">
                            <label>Bucket 150:</label>
                            <input value="$ {{number_format($client->BUCKET150, 2, '.', ',')}}" readonly="" data-type="">
                        </div>
                        <div class="exp-field">
                            <label>Bucket 180:</label>
                            <input value="$ {{number_format($client->BUCKET180, 2, '.', ',')}}" readonly="" data-type="">
                        </div>
                        <div class="exp-field">
                            <label>Bucket 210:</label>
                            <input value="$ {{number_format($client->BUCKET210, 2, '.', ',')}}" readonly="" data-type="">
                        </div>

                    </div>

                </div>

                <div class="exp-col">

                    <div class="exp-panel">
                        <div class="exp-panel-title">Información financiera</div>

                        <div class="exp-field">
                            <label>Morosidad:</label>
                            <input value="{{ $client->NIVELMOROSIDAD }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Corte:</label>
                            <input value="{{ \Carbon\Carbon::parse($client->DIACORTE)->format('d-m-Y') }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Estatus Castigo:</label>
                            <input value="{{ $client->ESTATUSCASTIGO }}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Último Pago:</label>
                            <input value="{{ \Carbon\Carbon::parse($client->MTULTIMOPAGO)->format('d-m-Y')}}" readonly="" data-type="">
                        </div>

                        <div class="exp-field">
                            <label>Clabe SPEI:</label>
                            <input value="{{ $client->CLAVESPEI }}" readonly="" data-type="">
                        </div>

                    </div>

                </div>
            </div>










