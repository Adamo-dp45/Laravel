@extends('admin.admin')

@section('title', $property->exists ? 'Editer un bien' : 'Créer un bien')

@section('content')

    <h1>@yield('title')</h1>

    <form class="gap-2" action="{{ route($property->exists ? 'admin.property.update' : 'admin.property.store', ['property' => $property]) }}" method="post" enctype="multipart/form-data" id="post-form"> {{-- 'route' on lui passer $property au lieu d'un tableau --}}
        @csrf
        @method($property->exists ? 'put' : 'post')

        <div class="row">
            <div class="col vstack gap-2" style="flex: 100;">
                <div class="row">
                    @include('shared.input', [
                        'name' => 'title',
                        'value' => $property->title,
                        'class' => 'col'
                    ])
                    <div class="col row">
                        @include('shared.input', ['name' => 'surface', 'value' => $property->surface, 'class' => 'col'])
                        @include('shared.input', ['name' => 'price', 'label' => 'Prix', 'value' => $property->price, 'class' => 'col'])
                    </div>
                </div>
                @include('shared.input', ['type' => 'textarea', 'name' => 'description', 'value' => $property->description])
                <div class="row">
                    @include('shared.input', ['name' => 'rooms', 'label' => 'Pièce', 'value' => $property->rooms, 'class' => 'col'])
                    @include('shared.input', ['name' => 'bedrooms', 'label' => 'Chambre', 'value' => $property->bedrooms, 'class' => 'col'])
                    @include('shared.input', ['name' => 'floor', 'label' => 'Etage', 'value' => $property->floor, 'class' => 'col'])
                </div>
                <div class="row">
                    @include('shared.input', ['name' => 'address', 'label' => 'Adresse', 'value' => $property->address, 'class' => 'col'])
                    @include('shared.input', ['name' => 'city', 'label' => 'Ville', 'value' => $property->city, 'class' => 'col'])
                    @include('shared.input', ['name' => 'postal_code', 'label' => 'Code postal', 'value' => $property->postal_code, 'class' => 'col'])
                </div>
                @include('shared.checkbox',  ['name' => 'sold', 'label' => 'Vendu', 'value' => $property->sold])
                @include('shared.select',  ['name' => 'options', 'class' => 'select', 'label' => 'Options', 'value' => $property->options()->pluck('id'), 'multiple' => true])

                <div>
                    <button class="btn btn-primary" type="submit">
                        @if ($property->exists)
                            Modifier
                            @else
                            Créer
                        @endif
                    </button>
                </div>
            </div>
            <div class="col vstack gap-3" style="flex: 25;">
                @foreach($property->pictures as $picture)
                    <div id="picture{{ $picture->id }}" class="position-relative">
                        <img src="{{ $picture->getImageURL() }}" alt="" class="w-100 d-block">
                        <button
                            type="button"
                            class="btn btn-danger position-absolute bottom-0 w-100 start-0"
                            hx-delete="{{ route('admin.picture.destroy', $picture) }}"
                            hx-swap="delete"
                            hx-target="#picture{{ $picture->id }}"
                        >
                            <span class="htmx-indicator spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Supprimer
                        </button>
                    </div>
                @endforeach
                @include('shared.upload', ['name' => 'pictures', 'label' => 'Images', 'multiple' => true])

                {{--
                    <div class="form-group mb-3">
                        <label for="pictures">Images</label>
                        <input
                            type="file"
                            multiple
                            name="pictures[]"
                            label="Drop files here or click to upload."
                            help="Upload files here and they won't be sent immediately"
                            id="pictures"
                            class="form-control"
                            is="drop-files"
                        />
                    </div>
                --}}
            </div>
        </div>
    </form>
@endsection