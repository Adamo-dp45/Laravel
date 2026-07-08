@extends('base')

@section('title', 'Article' . $post->title)

@section('content')
<div class="container">
    <article>
        <h1>{{ $post->title }}</h1>
        <p>
            {{ $post->content }}
        </p>
    </article>

    <form action="{{ route('comment.store') }}" method="post" class="mb-3">
        @csrf
        <div class="form-group mb-3">
            <textarea name="content" class="form-control" id=""></textarea>
        </div>
        <button class="btn btn-primary">Commenter</button>
    </form>

    <h2>Commentaires</h2>
    @foreach ($comments as $comment)
        <p>{{ $comment->content }}</p>
    @endforeach
</div>
@endsection