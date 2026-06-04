@extends('layouts.app')
@section('title')
<title>Generations</title>
@endsection
@section('content')

<h1>Generation List</h1>

<table >
    <tr>
        <th>ID</th>
        <th>Name</th>
    </tr>

    @foreach($generations as $generation)
    <tr>
        <td>{{ $generation->id }}</td>
        <td>{{ $generation->name }}</td>
    </tr>
    @endforeach

</table>

@endsection