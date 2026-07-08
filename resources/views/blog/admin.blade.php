@extends('admin.admin')

@section('title', 'Tous nos articles')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Tous les articles</h1>
        <a href="{{ route('blog.new') }}" class="btn btn-primary">Ajouter un article</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Slug</th>
                <th>Contenu</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
            <tr>
                <td>{{ $post->title }}</td>
                <td>{{ $post->slug }}</td>
                <td>{{ $post->content }}</td>
                <td>
                    <div class="d-flex gap-2 w-100 justify-content-end">
                        <a href="{{ route('blog.edit', ['post' => $post]) }}" class="btn btn-primary">Editer</a>
                        <form action="" method="post">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger" disabled>Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $posts->links() }}
@endsection