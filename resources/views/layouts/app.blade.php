<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" />
</head>

<body class="bg-light">
    @auth
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">QUIZ APP</a>
                <div class="ms-auto">
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm fw-bold">LOGOUT
                            ({{ Auth::user()->username }})</button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    <div class="container">
        <div class="row" style="margin-top: 5vh; margin-bottom: 5vh;">
            <div class="col-12 col-md-10 offset-md-1 px-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3">
                        <h2 class="text-center mb-0 fw-bold">@yield('title')</h2>
                    </div>
                    <div class="card-body p-0">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
