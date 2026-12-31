
            <div class="table-container">
                <table class="table">
                    <thead>
                        <th class="text-left">#</th>
                        <th class="text-left">Fecha de Pago</th>
                        <th class="text-left">Importe</th>
                    </thead>
                    <tbody id="resultsBody">
                        @foreach ($payments as $payment )
                            <tr>
                                <td>{{ $payment->NUMERO }}</td>
                                <td>{{Carbon\Carbon::parse($payment->FECHAPAGO)->format('d/m/Y')}}</td>
                                <td>$ {{number_format($payment->MONTOPAGO, 2, '.', ',')}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>