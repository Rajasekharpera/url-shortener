@extends('layouts.app')

@section('content')
<h2>Sales / Manager Dashboard</h2>

<h3>Generate Short URL</h3>

<form method="POST" action="/short-urls">
    @csrf
    <input type="text" name="url" placeholder="Enter URL" style="width:60%">
    <button class="btn">Generate</button>
</form>

@if($errors->any())
    <p style="color:red">{{ $errors->first() }}</p>
@endif

<h3>Generated Short URLs</h3>
@include('short_urls.table', ['urls' => $urls])
@endsection