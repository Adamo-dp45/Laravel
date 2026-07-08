<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @viteReactRefresh
    @vite(['resources/css/bootstrap.css', 'resources/js/app.js', 'resources/js/main.jsx'])
</head>
<body hx-ext="multi-swap, disable-element, morph" hx-swap="morph:innerHTML">

    @php
        $route = request()->route()->getName();
    @endphp

    <nav hx-boost="true" class="navbar navbar-expand-md navbar-light bg-primary mb-2">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">Laravel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#home" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="home">
                <ul class="navbar-nav me-auto mb-lg-0"> {{-- @class(['nav-link', 'active' => request()->route()->getName() === '/']) --}}
                    <li class="nav-item">
                        <a href="{{ route('blog.index') }}" @class(['nav-link', 'active' => str_starts_with($route, 'blog.')])>Blog</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('property.index') }}" @class(['nav-link', 'active' => str_starts_with($route, 'property.')])>Biens</a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a href="{{ route('conversations') }}" @class(['nav-link', 'active' => str_starts_with($route, 'conversations')])>Conversations</a>
                    </li>
                    @endauth
                </ul>
                <div class="navbar-nav ms-auto mb-2 mb-lg-0">
                    @auth
                        <form class="nav-item" action="{{ route('user.logout') }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="nav-link">Se deconnecter</button>
                        </form>
                    @endauth
                    @guest
                        <div class="nav-item">
                            <a href="{{ route('user.login') }}" class="nav-link">Se connecter</a>
                        </div>
                    @endguest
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

    @if ($errors->any()) {{-- Une astuce pour afficher les erreurs --}}
        <div class="alert alert-danger">
            <ul class="my-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

    <iframe width="560" height="315" src="https://www.youtube.com/embed/JEVUX5f55Wc?si=Umh7JegJz-B9lXMC" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

</body>
</html>