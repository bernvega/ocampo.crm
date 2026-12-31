    @foreach ($results as $result )
        <tr>
            <td>{{ $result->ID }}</td>
            <td>{{ $result->NOMBRE }}</td>
            <td><span class="badge @if($result->ESTATUS=='BAJA') badge-error @else badge-success @endif ">{{ $result->ESTATUS }}</span></td>
            <td>{{Carbon\Carbon::parse($result->FECHASIG)->format('d/m/Y')}}</td>
            <td>{{ $result->NOMBREBUCKET }}</td>
            <td class="py-4 space-x-2">
                <x-nav-link class="icon" href="{{ url('accounts/'.$result->BUCKET.'/'.$result->ID) }}" :hasBorder=false>
                    <i data-lucide="file-user"></i>
                </x-nav-link>

            </td>
        </tr>
    @endforeach
