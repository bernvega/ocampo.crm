    @foreach ($clusterReport as $result )
        <tr>
            <td>{{ $result->lead_id }}</td>
            <td><span class="badge badge-success">{{ $result->status }}</span></td>
            <td>Id {{ $result->campaign_id }}, {{ $result->campaign_name }} </td>
            <td>{{ $result->list_id }}</span></td>
            <td>{{ $result->server_name }}</span></td>
        </tr>
    @endforeach
