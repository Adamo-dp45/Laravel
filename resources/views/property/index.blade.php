@extends('base')

@section('title', 'Nos biens')

@section('content')
<style>
    .htmx-indicator {
        display: none;
    }
    .htmx-request .htmx-indicator { /* 'htmx-request' est mis sur l'élément quand il y'a un chargement */
        display: inline-block;
    }
</style>

<div class="bg-light p-5 mb-5 text-center">
    <form action="" method="get" class="container d-flex gap-2">
        <input type="number" placeholder="Surface minimum" class="form-control" name="surface" value="{{ $input['surface'] ?? '' }}">
        <input type="number" placeholder="Nombre de pièce minimum" class="form-control" name="rooms" value="{{ $input['rooms'] ?? '' }}">
        <input type="number" placeholder="Budget max" class="form-control" name="price" value="{{ $input['price'] ?? '' }}">
        <input type="text" placeholder="Mot clef" class="form-control" name="title" value="{{ $input['title'] ?? '' }}">
        <button class="btn btn-primary btn-sm flex-grow-0">Rechercher</button>
    </form>
</div>

<div class="container">
    <div class="row" id="properties">
        @foreach ($properties as $property)
            <div class="col-3 mb-3">
                @include('property.card')
            </div>
        @endforeach
    </div>
    {{-- HTMX
        - hx-get : On lui passe l'url de la page à appelé et il va remplacé l'élément par le contenu reçu
        - hx-post : Pour faire une requête en post
        - hx-swap : Pour lui indiquer comment il doit remplacer l'élément, 'outerHTML' pour remplacer le contenu du bouton par ce qu'il a reçu du serveur
        - hx-select="#properties > *" : Si on veut sélectionner une partie du résultat qu'on obtient mais est moins flexible et ne permet de sélectionner plusieurs éléments, si on veut le faire il faut installer une extension 'multi-swap' pour l'utiliser on doit rajouter l'attribut 'hx-ext="multi-swap"' sur notre body
            - <button hx-get="{{ $properties->nextPageUrl() }}" hx-swap="outerHTML" id="more" hx-select="#properties > *">Voir plus</button>

        - multi-swap - npm install htmx-ext-multi-swap
            - hx-swap : On peut choisir des éléments multiple à insérer
                - <button hx-get="{{ $properties->nextPageUrl() }}" hx-swap="multi:#properties:beforeend,#more:outerHTML" id="more" class="btn btn-primary">Voir plus</button>
                - L'avantage est que c'est le bouton qui vas piloter comment faire les remplaçement et va fonctionner qu'on renvoi une vue partielle ou pas mais le partiel est recommandé pour éviter qu'il nous renvoi le en têtes..
            - Ou - hx-select-oob : !! sauf que là c'est l'élément qui va spécifier les éléments qu'ils veut récupérer
                - <button hx-get="{{ $properties->nextPageUrl() }}" hx-select-oob="#properties:beforeend,#more:outerHTML" id="more" class="btn btn-primary">Voir plus</button>

        - htmx-indicator : Permet de rajouter un indicateur, par défaut a une opacité de 0 et au chargement devient visible et si on ne veut pas que l'élément prend ça place étant invisible on peut rajouter du css

        - Pour désactiver un élément lors de la requête on n'a l'extension 'disable-element' et pour l'activer on ajoute dans l'attribut 'hx-ext="multi-swap, disable-element"'
            - hx-disable-element : 'self' pour l'élément lui même ou un sélecteur pour un autre élément

        - Pour mettre en place une pagination infinie
            - hx-trigger : Permet de spécifier comment va être déclanché quelque chose
                - 'click' au clique
                - 'revealed' permet de déclanché l'évènement quand l'élément devient visible

        - On peut ajouter des attributs pour changer l'url
            - hx-push-url : Va pushé dans l'historique
            - hx-replace-url : Va remplacé l'historique

        - Pour gérer une édition de formulaire voir dans l'admin edit

        - On peut mettre le 'hx-boost' sur des éléments génériques comme la nav ce qui va le rendre navigation en ajax, va remplacer la partie body, si on n'a 'htmx' sur une page on doit lui indiquer dans les en têtes de vérifié du htmx qui n'est pas boosté, on l'a fais dans notre 'HTMXMiddleware' et pour vérifier dans la requête 'htmx-trigger'
            - Un autre point est qu'il ne permet de garder une iframe visible lors de la navigation, pour ça on peut utiliser une extension 'idiomorph' qui remplace le mécanisme de remplaçement du code html
                - npm install idiomorph - ensuite rajouter l'attribut sur le body et 'hx-swap="morph:innerHTML"' pour respecter le comportement par défaut, au lieu de faire remplacer la structure html il va faire la différence entre les éléments
                - La 2éme solution est d'entrourer notre page d'une div avec un id et de ne faire le remplacement que dans cette div, les éléments constants entre les pages serait en dehors

        - On n'a aussi 'alpine-morph' l'extension qui permet de faire fonctionné htmx et alpine ensemble

        -- Si on duplique les vues on doit avoir la même structure html dans les 2
    --}}
    <div style="width: max-content;" class="mx-auto my-4" id="more">
        <button
            hx-get="{{ $properties->nextPageUrl() }}"
            hx-select-oob="#properties:beforeend,#more:outerHTML"
            hx-disable-element="self"
            hx-trigger="revealed"
            hx-replace-url="true"
            class="btn btn-primary"
        >
            <span class="spinner-border spinner-border-sm htmx-indicator" role="status" aria-hidden="true"></span>
            Voir plus
        </button>
    </div>

    {{-- Sans le select-oob
        <button
            hx-get="{{ $properties->nextPageUrl() }}"
            hx-swap="outerHTML"
            id="more"
            class="btn btn-primary"
        >
            <span class="spinner-border spinner-border-sm htmx-indicator" role="status" aria-hidden="true"></span>
            Voir plus
        </button>
    --}}

    <div class="my-4" style="display: none;">
        {{ $properties->links() }}
    </div>
</div>
@endsection