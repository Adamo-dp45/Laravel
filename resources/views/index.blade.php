@extends('base')

@section('title', 'Accueil | Laravel')

@section('content')
<style>
    #messages {
        border: 1px solid #CCC;
        height: 50vh;
        margin-bottom: 10px;
        padding: 10px;
    }

    #messages :nth-child(odd) {
        background-color: #AAA;
    }
</style>
<div class="bg-light p-5 mb-5 text-center">
    <div class="container">
        <h1 class="display-4">Laravel</h1>
    </div>
</div>

{{-- Pour écrire du php --}}
@php
$type = 'danger';
@endphp

<div class="container">
    {{-- Permission
        @can('delete', $property)
            @elsecan
        @endcan
        @cannot('delete', $property) -- S'il n'a pas la permission
        @endcannot
    --}}

    {{-- Pour accéder à l'utilisateur connecté
        @auth
            {{ Auth::user()->name }}
        @endauth
    --}}
    @auth
    <div>
        <span>{{ Auth::user()->unreadNotifications()->count() }}</span>
    </div>
    <p>
        @foreach (Auth::user()->unreadNotifications as $n)
            <a href="{{ route('notification.show', $n) }}">
                {{ ($n->type)::toText($n->data) }}
            </a><br>
        @endforeach
    </p>
    @endauth

    <div id="root"></div>

    {{-- Jwt - Système de présence --}}
    <ul class="mb-2" id="presence" data-token="{{ $token }}"></ul>
    {{--
        <div id="messages"></div>
        <form class="form" action="">
            <input type="text" name="name" id="name" placeholder="Entrer votre nom">
            <input type="text" name="message" id="message" placeholder="Entrer votre message">
            <button class="btn btn-primary">Envoyer</button>
        </form>
    --}}

    <p>
        <a href="{{ route('admin.property.index') }}">Aller à l'administration</a>
    </p>

    <h4>Laravel Breeze</h4>
    <ul class="list-inline">
        <li class="list-inline-item">
            <a href="{{ route('login') }}">Login</a>
        </li>
        <li class="list-inline-item">
            <a href="{{ route('register') }}">Register</a>
        </li>
        <li class="list-inline-item">
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </li>
    </ul>

    <h5 class="display-6">Packages</h5>
    <ul class="list-inline">
        <li class="list-inline-item">
            <a href="{{ route('data') }}">Laravel Data</a>
        </li>
        <li class="list-inline-item">
            <a href="{{ route('echo') }}">Laravel Echo</a>
        </li>
        <li class="list-inline-item">
            <a href="{{ route('inertia') }}">Inertia</a>
        </li>
        <li class="list-inline-item">
            <a href="{{ route('filemanager') }}">Filemanager</a>
        </li>
        @auth
        <li class="list-inline-item">
            <a href="{{ route('sanctom') }}">Sanctom</a>
        </li>
        <li class="list-inline-item">
            <a href="{{ route('passport', [
                'user' => Auth::user()
            ]) }}">Passport Client</a>
        </li>
        <li class="list-inline-item">
            <a href="{{ route('redirect') }}">Passport Redirect</a>
        </li>
        @endauth
    </ul>
    <button id="echo" class="btn btn-secondary">Notifier</button>
    {{-- <livewire:user-table></livewire:user-table> --}}

    <form action="{{ route('intervention') }}" method="post">
        @csrf
        <button class="btn btn-primary">Resize</button>
    </form>

    <p>
        {{ __('property.Where') }}
        {{ __('Interested in this property') }}
        {{ __('Interested in this property :title', ['title' => 'Mon titre']) }}
        {{-- Ou.. ensuite modifier le fichier 'fr.json' crée grâce laravel-lang 
            'Interested in this property' => 'Intérèssé par le bien',
            'Interested in this property :title' => 'Intérèssé par le bien :title' -- Avec params
        --}}
    </p>

    <h1>Nos derniers biens</h1>
    <div class="row">
        @foreach ($properties as $property)
            <div class="col-3 mb-3">
                @include('property.card')
            </div>
        @endforeach
    </div>

    <h1>Mes tokens</h1>
    {{-- 
        foreach ($user->tokens as $token) {

        }
    --}}

    <x-alert 
        {{-- type="danger" --}}
        :type="$type" {{-- Dynamique --}}
        class="fw-bold"
    >
        Alert
    </x-alert> {{-- Composant blade --}}
</div>
@endsection