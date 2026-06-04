@extends('layouts.app')
@section('title')
<title>Terms</title>
@endsection
@section('content')

<h1>Term List</h1>

<table >
    <tr>
        <th>ID</th>
        <th>Name</th>
    </tr>

    @foreach($terms as $term)
    <tr>
        <td>{{ $term->id }}</td>
        <td>{{ $term->name }}</td>
    </tr>
    @endforeach

</table>

@endsection