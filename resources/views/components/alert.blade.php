<div class="alert alert-{{ $type }}" {{ $attributes }}> {{-- Pour récupérer tous les attributs qui ne sont pas gérer par le composant, $attributes->merge(['class', "alert alert-{{ $type }}"]) - Rajoute, va fusionner les attributs qu'il a avec celui-ci --}}
    Composant {{ $slot }} {{ $prefix }}
</div>