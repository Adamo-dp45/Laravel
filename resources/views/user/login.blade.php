@extends('base')

@section('title', 'Se connecter')

@section('content')
<div class="container">
    <h1>@yield('title')</h1>
    <form action="{{ route('login') }}" method="post" class="vstack gap-3">
        @csrf
        <div class="form-group mb-2">
            <label for="">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control">
            @error('email')
                {{ $message }}
            @enderror
        </div> {{-- 'old' on ne mais pas de deuxième param si on ne veut pas préremplir --}}
        <div class="form-group">
            <label for="">Mot de passe</label>
            <input type="password" name="password" class="form-control">
            @error('password')
                {{ $message }}
            @enderror
        </div>
        <div>
            <button class="btn btn-primary">Se connecter</button>
        </div>
    </form>
</div>
@endsection