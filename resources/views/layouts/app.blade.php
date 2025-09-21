<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel Dashboard') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body { min-height:100vh; background:#f8f9fa; }
        .sidebar { min-width:200px; max-width:200px; background:#343a40; color:#fff; }
        .sidebar a { color:#adb5bd; display:block; padding:10px; text-decoration:none; }
        .sidebar a:hover { background:#495057; color:#fff; }
        .content { margin-left:200px; padding:20px; }
        .card-stat { background:#fff; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,.1); }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar d-flex flex-column position-fixed vh-100">
        <h4 class="text-center py-3">{{ config('app.name', 'Dashboard') }}</h4>
        <a href="{{ route('dashboard') }}"><i class="fa fa-home me-2"></i> Dashboard</a>
            <a href="{{ route('products.index') }}"><i class="fa fa-box me-2"></i> Products</a>
    </div>
    <div class="content flex-grow-1">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 rounded">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">{{ config('app.name', 'Dashboard') }}</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @if(auth()->check())
                        <li class="nav-item">
                            <form action="{{ auth()->user()->role === 'admin' ? route('admin.logout') : route('manager.logout') }}" method="GET" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-success">Login</a>
                        </li>
                    @endif
                </ul>
            </div>
            </div>
        </nav>

        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
@vite('resources/js/app.js')
</body>
</html>
