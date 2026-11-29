
@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<h1>Courses</h1>

<a href="{{ route('courses.create') }}" class="btn btn-primary">Add Course</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Duration</th>
        <th>Fee</th>
        <th>Difficulty</th>
        <th>Actions</th>
    </tr>

    @foreach ($courses as $course)
    <tr>
        <td>{{ $course->id }}</td>
        <td>{{ $course->name }}</td>
        <td>{{ $course->duration }}</td>
        <td>{{ $course->fee }}</td>
        <td>{{ $course->difficulty }}</td>
        <td>
            <a href="{{ route('courses.show', $course) }}">View</a>
            <a href="{{ route('courses.edit', $course) }}">Edit</a>
            <x-delete-form :action="route('courses.destroy', $course)" />
        </td>
    </tr>
    @endforeach
</table>
@endsection
