@extends('admin.admin')

@section('title', 'Modifier l\'article ' . $post->title)

@section('content')
<div class="container">
    <h1>Modifier l'article {{ $post->title }}</h1>
    @include('blog.form')
</div>
@endsection