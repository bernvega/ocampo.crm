           <div class="exp-layout">
                @if($agreement)
                <div class="exp-col">
                    <div class="exp-panel">
                            <div class="exp-panel-title">Convenio</div>
                            <div class="exp-field">
                                <label>Número convenio</label>
                                <input value="{{$agreement->NUMERO}}" readonly="" data-type="">
                            </div>

                            <div class="exp-field">
                                <label>Fecha convenio</label>
                                <input value="{{Carbon\Carbon::parse($agreement->FECHA)->format('d/m/Y H:i:s')}}" readonly="" data-type="">
                            </div>

                            <div class="exp-field">
                                <label>Saldo</label>
                                <input value="$ {{number_format($agreement->SALDO, 2, '.', ',')}}" readonly="" data-type="">
                            </div>

                            <div class="exp-field">
                                <label>Importe Convenio</label>
                                <input value="$ {{number_format($agreement->IMPORTE, 2, '.', ',')}}" readonly="" data-type="">
                            </div>

                            <div class="exp-field">
                                <label>Plazo</label>
                                <input value="{{$agreement->PLAZO}}" readonly="" data-type="">
                            </div>

                            <div class="exp-field">
                                <label>Asesor</label>
                                <input value="{{$agreement->ASESOR}}" readonly="" data-type="">
                            </div>

                    </div>

                </div>

                <div class="exp-col">

                    <div class="exp-panel">
                        <div class="exp-panel-title">Detalle del Convenio</div>

                        <table class="table m-2">
                            <thead>
                                <th class="text-left">#</th>
                                <th class="text-left">Monto Pago</th>
                                <th class="text-left">Fecha Pago</th>
                                <th class="text-left">Realizado</th>
                            </thead>
                            <tbody id="resultsBody">
                                @foreach ($details as $detail )
                                    <tr>
                                        <td>{{ $detail->NUMEROPAGO }}</td>
                                        <td>$ {{number_format($detail->MONTOPAGO, 2, '.', ',')}}</td>
                                        <td>{{Carbon\Carbon::parse($detail->FECHAPAGO)->format('d/m/Y')}}</td>
                                        <td>@if($detail->REALIZADO==1)<i data-lucide="circle-check" style="stroke:var(--color-success);"></i>@else<i data-lucide="circle-x" style="stroke:var(--color-error);"></i>@endif</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @else
                    <h3>La cuenta no tiene convenios</h3>
                @endif

            </div>
