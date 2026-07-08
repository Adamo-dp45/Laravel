<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Admin</title>
    @vite(['resources/css/bootstrap.css', 'resources/js/app.js'])
</head>
<style>
    @layer reset {
        button {
            all: unset; /* Reset toutes les infos sur les boutons */
        }
    }
</style>
<body>

    @php
        $route = request()->route()->getName();
    @endphp

    <nav class="navbar navbar-expand-md navbar-light bg-light mb-2">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">Admin | Laravel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#home" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="home">
                <ul class="navbar-nav me-auto mb-lg-0">
                    <li class="nav-item">
                        <a href="{{ route('blog.admin') }}" @class(['nav-link', 'active' => str_starts_with($route, 'blog.admin')])>Gestion les articles</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.property.index') }}" @class(['nav-link', 'active' => str_starts_with($route, 'admin.property')])>Gestion les biens</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.option.index') }}" @class(['nav-link', 'active' => str_starts_with($route, 'admin.option')])>Gestion les options</a>
                    </li>
                </ul>
                <div class="ms-auto">
                    @auth
                    <ul class="navbar-nav">
                        <li class="navbar-item">
                            <form class="nav-item" action="{{ route('user.logout') }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="nav-link">Se deconnecter</button>
                            </form>
                        </li>
                    </ul>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <div class="container">
        @if(session('danger'))
            <div class="alert alert-danger">
                {{ session('danger') }}
            </div>
        @endif
    </div>

    @if ($errors->any()) {{-- Une astuce pour afficher les erreurs --}}
        <div class="alert alert-danger">
            <ul class="my-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="container">
        @yield('content')
    </div>

</body>
</html>