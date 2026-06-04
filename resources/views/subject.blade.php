@extends('layouts.app')
@section('title')
<title>Subjects</title>
@endsection
@section('content')

<h1>Subject List</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
    </tr>

    @foreach($subjects as $subject)
    <tr>
        <td>{{ $subject->id }}</td>
        <td>{{ $subject->name }}</td>
        <td>{{ $subject->description }}</td>
    </tr>
    @endforeach

</table>

@endsection