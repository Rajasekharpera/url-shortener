@extends('layouts.app')

@section('content')
<h2>Super Admin Dashboard</h2>

<p><strong>Clients Overview</strong></p>

<table>
    <tr>
        <th>Company</th>
        <th>Total Users</th>
        <th>Total URLs</th>
    </tr>
    @foreach($companies as $company)
    <tr>
        <td>{{ $company->name }}</td>
        <td>{{ $company->users->count() }}</td>
        <td>{{ $company->shortUrls->count() }}</td>
    </tr>
    @endforeach
</table>

<h3>Generated Short URLs</h3>
@include('short_urls.table', ['urls' => $urls])
@endsection