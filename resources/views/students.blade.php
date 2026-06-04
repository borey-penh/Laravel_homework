@extends('layouts.app')
@section('title')
<title>Students</title>
@endsection
@section('content')

<h1>Student List</h1>

<table >
    <tr>
        <th>ID</th>
        <th>Student ID</th>
        <th>Name</th>
        <th>Email</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student->id }}</td>
        <td>{{ $student->student_id }}</td>
        <td>{{ $student->first_name }} {{ $student->last_name }}</td>
        <td>{{ $student->email }}</td>
    </tr>
    @endforeach

</table>

@endsection