@extends('base')

@section('title', 'Filemanager | Laravel')

@section('content')
{{-- Il y'a des exemples dans les fichiers du package --}}
    <file-manager
        endpoint="http://127.0.0.1:8000/api/folders"
        lazy-folders {{-- Par défaut affiche tous les dossiers, avec le mode 'lazy-folders' affiche que les premiers niveau de dossier(dossier racine) et lorsqu'on clique il affichera les dossiers enfants (pour éviter de charger tous les dossiers en même temps) --}}
        layout="rows" {{-- Par défaut 'grid' --}}
        hidden {{-- Pour l'évènement --}}
    ></file-manager>

    <div class="container">
        {{-- On peut avoir des évènements --}}
        <input type="text" class="form-control mb-3 input">
        <button class="btn btn-primary button">Sélectionner une image</button>
    </div>
@endsection