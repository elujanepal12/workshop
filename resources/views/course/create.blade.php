
@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
<h1>Add Course</h1>

<form action="{{ route('courses.store') }}" method="POST">
    @include('course._form')
</form>

<a href="{{ route('courses.index') }}">Back</a>
@endsection
