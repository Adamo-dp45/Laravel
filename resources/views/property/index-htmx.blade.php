{{--
    - id : Pour dire que ce contenu ira dans la partie properties dans la page index.blade.php

    - hx-swap-oob : Permet d'indiquer qu'il prenne ce contenu pour le remplacer
        - beforeend : Car c'est une propriété qu'on peut mettre dans 'insertAdjacentHTML' qui permet de piloter comment le contenu va être insérer
--}}

<div
    class="row"
    id="properties"
    hx-swap-oob="beforeend"
>
    @foreach ($properties as $property)
    <div class="col-3 mb-3">
        @include('property.card')
    </div>
    @endforeach
</div>

{{--
    - id : Pour qu'il sache sur quel élément il va grèffé les choses

    - hx-swap-oob : Pour qu'il fasse le remplacement

    -- Sans le select-oob
    <button
        hx-get="{{ $properties->nextPageUrl() }}"
        hx-swap-oob="true"
        id="more"
        class="btn btn-primary"
    >
        <span class="spinner-border spinner-border-sm htmx-indicator" role="status" aria-hidden="true"></span>
        Voir plus
    </button>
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
