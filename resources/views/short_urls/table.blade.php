<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Original URL</th>
            <th>Short URL</th>
            <th>User</th>
            <th>Company</th>
        </tr>
    </thead>
    <tbody>
        @forelse($urls as $url)
            <tr>
                <td>{{ $url->id }}</td>
                <td>{{ $url->original_url }}</td>
                <td>
                    <a href="{{ url('/s/'.$url->short_code) }}" target="_blank">
                        {{ url('/s/'.$url->short_code) }}
                    </a>
                </td>
                <td>{{ $url->user->name ?? '-' }}</td>
                <td>{{ $url->company->name ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No URLs found</td>
            </tr>
        @endforelse
    </tbody>
</table>