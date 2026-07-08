<form action="" method="post" enctype="multipart/form-data">
    @csrf
    @method($post->id ? 'PATCH' : 'POST') <!-- Va permettre d'utiliser cette méthode grâce à un champ caché -->
    <div class="form-group mb-3">
        <label for="">Titre</label>
        <input type="text" value="{{ old('title', $post->title) }}" name="title" id="" class="form-control">
        @error('title')
            {{ $message }}
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="form-control">
        @error('slug')
            {{ $message }} <!-- Va nous dire que le slug est déjà pris, donc on devra l'ignorer -->
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="">Contenu</label>
        <textarea name="content" class="form-control" id="">{{ old('content', $post->content) }}</textarea>
        @error('content')
            {{ $message }}
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="">Image</label>
        <input type="file" name="image" class="form-control">
        @error('image')
            {{ $message }}
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="">Categorie</label>
        <select class="form-control" name="category_id" id="">
            <option value="">Selectionner une catégorie</option>
            @foreach ($categories as $category)
                <option @selected(old('category_id', $post->category_id) === $category->id) value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select> {{--
            @selected Permet de rejouter un attribut selected
            Lors de la soumission si je ne veux pas l'utilisateur entre n'importe quoi on vas dans FormPostRequest
        --}}
        @error('category_id')
            {{ $message }}
        @enderror
        </div>
        @php
            $tagsIds = $post->tags()->pluck('id');
        @endphp
        <div class="form-group mb-3">
            <label for="">Tags</label>
            <select multiple class="form-control" name="tags[]" id="">
                @foreach ($tags as $tag)
                    <option @selected($tagsIds->contains($tag->id)) value="{{ $tag->id }}">{{ $tag->name }}</option>
                @endforeach
            </select> {{--
                $post->tags()->pluck('id') -- On peut le récupérer les id de cette manière mais va selectionner toutes les infos conçernant les tags alors que nous on veut que les id
                - 'pluck' permet de récuperer les informations et nous renvoyer que ceux qui corresponds

                Ensuite dans 'FormPostRequest' on gère les règles de validations
            --}}
            @error('tags')
                {{ $message }}
            @enderror
        </div>
    <button class="btn btn-primary">
        @if($post->id)
            Modifier
        @else
            Créer
        @endif
    </button>
</form>
