@extends('admin.admin')

@section('title', 'Toutes nos options')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Tous les options</h1> {{-- @yield('title') --}}
        <a href="{{ route('admin.option.create') }}" class="btn btn-primary">Ajouter une option</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($options as $option)
            <tr>
                <td>{{ $option->name }}</td>
                <td>
                    <div class="d-flex gap-2 w-100 justify-content-end">
                        <a href="{{ route('admin.option.edit', ['option' => $option]) }}" class="btn btn-primary">Editer</a>
                        <form action="{{ route('admin.option.destroy', ['option' => $option]) }}" method="post">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $options->links() }}
@endsection