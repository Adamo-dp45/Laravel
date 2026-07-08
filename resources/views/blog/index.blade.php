@extends('base')

@section('title', 'Acceuil du blog')

@section('content')
<div class="container">
    <h1 class="display-6 mb-3">Blog</h1>

    @foreach ($posts as $post)
        <article>
            <h2>{{ $post->title }}</h2>
            @if($post->category) {{-- Ou.. $post->category?->name --}}
            <p class="text-muted">Catégorie : <strong>{{ $post->category?->name }}</strong>@if (!$post->tags->isEmpty()),@endif</p>
            @endif
            @if (!$post->tags->isEmpty())
                Tags :
                @foreach ($post->tags as $tag)
                    <a href="{{ route('posts.tags', ['id' => $tag->id]) }}" class="badge bg-secondary">{{ $tag->name }}</a>
                @endforeach
            @endif
            @if($post->image)
                <img style="width: 100%; height: 300px; object-fit: cover;" src="{{ app(\App\Service\ImagePathGenerator::class)->generate($post->image, 320, 240) }}" alt="">
                {{--
                    <img style="width: 100%; height: 300px; object-fit: cover;" src="{{ image('default.jpg', 400, 400) }}" alt="">
                --}}
                {{-- 
                    <img style="width: 100%; height: 300px; object-fit: cover;" src="/storage/{{ $post->image }}" alt=""> - Ce chemin ne nous mène pas à notre image donc il faut taper dans le terminal - php artisan storage:link, va créer un lien symbolique entre le dossier public/storage et storage/app/public

                    Ou.. $post->imageUrl() si on l'utilise il faudra modifier la variable d'environnement APP_URL pour qu'il corresponde à cause de la méthode url
                --}}
            @endif
            <p>
                {{ $post->content }}
            </p>
            <p>
                <a href="{{ route('blog.show', ['post' => $post]) }}" class="btn btn-primary">Lire la suite</a>
            </p>
        </article>
    @endforeach

    {{ $posts->links() }}

    @forelse ($posts as $post)
        @empty
    @endforelse
    @dump(request()->route()->getName()) {{-- Nom de la route --}}
</div>
@endsection