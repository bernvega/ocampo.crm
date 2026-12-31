            <table class="table">
                <thead>
                    <th class="text-left">#</th>
                    <th class="text-left">Teléfono</th>
                    <th class="text-left">Pertenece</th>
                    <th class="text-left">Estatus</th>
                    <th class="text-left">Fecha Alta</th>
                </thead>
                <tbody id="resultsBody">
                    @foreach ($phones as $phone )
                        <tr>
                            <td>{{ $phone->NUMERO }}</td>
                            <td>{{ $phone->TELEFONO }}</td>
                            <td>{{ $phone->PERTENECE }}</td>
                            <td>{{ $phone->ESTATUS }}</td>
                            <td>{{Carbon\Carbon::parse($phone->FECHAALTA)->format('d/m/Y H:i:s')}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
