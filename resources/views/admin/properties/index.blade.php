@extends('admin.admin')

@section('title', 'Tous nos biens')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Tous les biens</h1> {{-- @yield('title') --}}
        <a href="{{ route('admin.property.create') }}" class="btn btn-primary">Ajouter un bien</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Surface</th>
                <th>Prix</th>
                <th>Ville</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($properties as $property)
            <tr>
                <td>{{ $property->title }}</td>
                <td>{{ $property->surface }}m²</td>
                <td>{{ number_format($property->price, thousands_separator: ' ') }}</td>
                <td>{{ $property->city }}</td>
                <td>
                    {{-- HTMX
                        - hx-boost : Veut dire que le lien vas être boosté par htmx et vas l'utiliser, si on fais un 'CTRL clic' va utilise le comportement normal mais si je clique il va faire une requête htmx
                        - hx-select : Pour récupérer le formulaire
                        - hx-target : La cible de la réponse pour être remplacé par le contenu, 'this' lui même, 'closest .card' le parent avec la class card le plus proche
                    --}}
                    <div class="d-flex gap-2 w-100 justify-content-end" hx-target="this">
                        <a
                            href="{{ route('admin.property.edit', ['property' => $property]) }}" class="btn btn-primary"

                            hx-boost="true"
                            hx-select="#post-form"
                        >Editer</a>
                        <form action="{{ route('admin.property.destroy', ['property' => $property]) }}" method="post">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $properties->links() }}
@endsection