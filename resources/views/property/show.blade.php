@extends('base')

@section('title', 'Bien |' . $property->title)

@section('content')

<div class="container">
    <div class="mt-4">
        <div class="row">
            <div class="col-md-8">
                <div data-slider>
                    @foreach ($property->pictures as $picture)
                        <img src="{{ $picture->getImageURL(800, 530) }}" class="card-img-top" style="width: 100%; height: auto;" alt="">

                        {{-- Glide
                            <img src="{{ app(\App\Service\ImagePathGenerator::class)->generate($picture->filename, 400, 400) }}" class="card-img-top" style="width: 100%; height: auto;" alt="">
                        --}}
                    @endforeach
                </div>
            </div>
            <div class="col-md-4">
                <h1>{{ $property->title }}</h1>
                <h2>{{ $property->rooms }} pièces - {{ $property->surface }} m²</h2>

                <div class="text-primary fw-bold" style="font-size: 4rem;">
                    {{ number_format($property->price, thousands_separator: ' ') }}
                </div>
                <hr>
                <h4>Intérèssé par ce bien !</h4>
                @include('shared.flash')
                {{-- On pourrait aussi dire s'il y'a un message flash tu masque ce formulaire --}}
                <form action="{{ route('property.contact', ['property' => $property]) }}" method="post" class="gap-2 vstack">
                    @csrf
                    <div class="row">
                        <x-input class="col" name="firstname" label="Prénom"></x-input> {{-- :value= --}}
                        {{-- @include('shared.input',  ['name' => 'firstname', 'label' => 'Prénom', 'class' => 'col']) --}}
                        @include('shared.input',  ['name' => 'lastname', 'label' => 'Nom', 'class' => 'col'])
                    </div>
                    <div class="row">
                        @include('shared.input',  ['name' => 'phone', 'label' => 'Téléphone', 'class' => 'col'])
                        @include('shared.input',  ['type' => 'email', 'name' => 'email', 'label' => 'Email', 'class' => 'col'])
                    </div>
                    @include('shared.input',  ['type' => 'textarea', 'name' => 'message', 'label' => 'Votre message', 'class' => 'col'])
                    <div>
                        <button class="btn btn-primary">Nous contactez</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <p>{!! nl2br($property->description) !!}</p> {{-- N'interprète pas, ex markdown --}}
        <div class="row">
            <div class="col-8">
                <h2>Caractéristique</h2>
                <table class="table table-striped">
                    <tr>
                        <td>Surface habitable</td>
                        <td>{{ $property->surface }}</td>
                    </tr>
                    <tr>
                        <td>Pièces</td>
                        <td>{{ $property->rooms }}</td>
                    </tr>
                    <tr>
                        <td>Chambres</td>
                        <td>{{ $property->bedrooms }}</td>
                    </tr>
                    <tr>
                        <td>Etages</td>
                        <td>{{ $property->floor ?: 'Rez de chaussé' }}</td>
                    </tr>
                    <tr>
                        <td>Localisation</td>
                        <td>
                            {{ $property->address }}<br/>
                            {{ $property->city }} ({{ $property->postal_code }})
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-4">
                <h2>Spécificités</h2>
                <ul class="list-group">
                    @foreach ($property->options as $option)
                    <li class="list-group-item">{{ $option->name }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection