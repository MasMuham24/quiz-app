@extends('layouts.auth')
@section('title', 'USER REGISTER')

@section('content')
<div class="p-4">
    <form action="/register" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary">REGISTER</button>
        </div>
        <p class="mt-3 text-center">Already have an account? <a href="{{ route('login') }}">Login here</a></p>
    </form>
</div>
@endsection
