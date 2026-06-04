@extends('layouts.app')
@section('title')
<title>Teachers</title>
@endsection
@section('content')

<h1>Teacher List</h1>

<table >
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
    </tr>

    @foreach($teachers as $teacher)
    <tr>
        <td>{{ $teacher->id }}</td>
        <td>{{ $teacher->first_name }} {{ $teacher->last_name }}</td>
        <td>{{ $teacher->email }}</td>
        <td>{{ $teacher->phone }}</td>
    </tr>
    @endforeach

</table>

@endsection