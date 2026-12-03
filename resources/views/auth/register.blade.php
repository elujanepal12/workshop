@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white shadow rounded">

    <h1 class="text-2xl font-bold mb-6">Register</h1>

    @if ($errors->any())
        <div class="text-red-500 mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/register" method="POST">
        @csrf

        <div class="mb-4">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label>Password</label>
            <input type="password" name="password"
                class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation"
                class="w-full border p-2 rounded" required>
        </div>

        <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded">
            Register
        </button>
    </form>

    <p class="mt-4">
        Already have an account?
        <a href="/login" class="text-blue-600">Login</a>
    </p>

</div>
@endsection
