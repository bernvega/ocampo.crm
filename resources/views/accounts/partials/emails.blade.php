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
                            <td>{{ $phone->Email }}</td>
                            <td>{{ $phone->Nombre }}</td>
                            <td>{{Carbon\Carbon::parse($email->EntryDt)->format('d/m/Y H:i:s')}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
