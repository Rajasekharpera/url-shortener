<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Original URL</th>
            <th>Short URL</th>
            <th>Created On</th>
        </tr>
    </thead>
    <tbody>
        @forelse($urls as $url)
            <tr>
                <td>{{ $url->id }}</td>
                <td>{{ $url->original_url }}</td>
                <td>
                    <a href="{{ url('/s/' . $url->short_code) }}" target="_blank">
                        {{ url('/s/' . $url->short_code) }}
                    </a>
                </td>
                <td>{{ optional($url->created_at)->format('Y-m-d H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No URLs found</td>
            </tr>
        @endforelse
    </tbody>
</table>