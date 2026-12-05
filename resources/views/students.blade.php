@extends('layout.app')

@section('title', 'Students')

@section('content')
    <h1>Students List</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Student ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Course</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->studentID }}</td>
                    <td>{{ $student->firstName }}</td>
                    <td>{{ $student->lastName }}</td>
                    <td>{{ $student->course }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection
