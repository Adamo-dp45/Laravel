<div class="card">
    @if ($property->getPicture())
        <img src="{{ $property->getPicture()->getImageURL(360, 230) }}" class="w-100" alt="">
        {{-- Glide
            <img src="{{ app(\App\Service\ImagePathGenerator::class)->generate($property->getPicture()->filename, 300, 200) }}" class="card-img-top" alt="">
        --}}
    @else
        <img src="/images/default.jpg" class="card-img-top" alt="">
    @endif
    <div class="card-body">
        <h5 class="card-title">
            <a href="{{ route('property.show', ['property' => $property]) }}">{{ $property->title }}</a>
        </h5>
        <p class="card-text">{{ $property->surface }}m² {{ $property->city }} ({{ $property->postal_code }})</p>
        <div class="text-primary fw-bold" style="font-size: 1.4rem;">
            {{ number_format($property->price, thousands_separator: ' ') }} FCFA
        </div>
    </div>
</div>