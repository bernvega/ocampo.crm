        @foreach ($results as $result )
            <tr>
                <td><strong>{{ $result->NOMBREBUCKET }}</strong></td>
                <td>Id. {{ $result->ID }} Cta. {{ $result->CUENTA }}, {{ $result->NOMBRE }} </td>
                <td><span class="badge @if($result->ESTATUS=='BAJA') badge-error @else badge-success @endif ">{{ $result->ESTATUS }}</span></td>
                <td class="py-4 space-x-2">
                    <x-nav-link class="icon" href="{{ url('accounts/'.$result->BUCKET.'/'.$result->ID) }}" :hasBorder=false>
                        <i data-lucide="file-user"></i>
                    </x-nav-link>
                </td>
            </tr>
        @endforeach