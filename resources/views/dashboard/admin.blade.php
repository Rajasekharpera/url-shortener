@extends('layouts.app')

@section('content')
    <h2>Client Admin Dashboard</h2>

    <h3>Generated Short URLs</h3>
    @include('short_urls.table', ['urls' => $urls])

    <h3>Team Members</h3>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
            </tr>
        @endforeach
    </table>
@endsection