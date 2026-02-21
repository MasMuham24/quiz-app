@extends('layouts.auth')
@section('title', 'USER LOGIN')

@section('content')
    <div class="p-4">
        @if ($errors->any())
            <div class="alert alert-danger p-2 small mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label text-muted small">USERNAME</label>
                <input type="text" name="username" class="form-control @error('message') is-invalid @enderror" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-muted small">PASSWORD</label>
                <input type="password" name="password" class="form-control @error('message') is-invalid @enderror" required>
            </div>
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary py-2">LOGIN</button>
            </div>
        </form>

        <div class="text-center my-3">
            <hr class="text-muted">
        </div>

        <div class="d-grid">
            <a href="/register" class="btn btn-light border py-2">REGISTER</a>
        </div>
    </div>
@endsection
