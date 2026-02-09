@extends('layouts.app')

@section('content')
<h2>Client Member Dashboard</h2>

<h3>Available Short URLs</h3>
@include('short_urls.table', ['urls' => $urls])
@endsection