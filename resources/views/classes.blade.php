@extends('layouts.app')
@section('title')
<title>Classes</title>
@endsection
@section('content')

<h1>Class List</h1>

<table >
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
    </tr>

    @foreach($classes as $class)
    <tr>
        <td>{{ $class->id }}</td>
        <td>{{ $class->name }}</td>
        <td>{{ $class->description }}</td>
    </tr>
    @endforeach

@endsection

