@extends('base')

@section('title', 'Conversations | Laravel')

@section('content')
<div class="container my-4">
    <div class="row">
        <div class="col-md-3 mb-sm-3">
            @include('conversations.users', ['users' => $users, 'unread' => $unread])
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ $user->name }}</div>
                <div class="card-body conversations">

                    @if ($messages->hasMorePages()) {{-- Vu qu'il est une instance du paginator --}}
                        <div class="mb-2">
                            <a href="{{ $messages->nextPageUrl() }}" class="btn btn-light">
                                Voir les messages précédents
                            </a>
                        </div>
                    @endif

                    @foreach (array_reverse($messages->items()) as $message) {{-- Vu qu'on un paginator --}}
                        <div class="row">
                            <div class="col-md-10 {{ $message->from->id !== $user->id ? 'offset-5 text-right' : '' }}">
                                <p>
                                    <strong>{{ $message->from->id !== $user->id ? 'Moi' : $message->from->name }}</strong> <br>
                                    {!! nl2br(e($message->content)) !!} {{-- On arrête d'échapper les chaines de caractère et on utilise nl2br --}}
                                </p>
                            </div>
                        </div>
                        <hr>
                    @endforeach

                    @if ($messages->previousPageUrl())
                        <div class="mb-2">
                            <a href="{{ $messages->previousPageUrl() }}" class="btn btn-light">
                                Voir les messages suivants
                            </a>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="" method="post">
                        @csrf {{--  Ou - csrf_field() --}}
                        <div class="form-group mb-2">
                            <textarea name="content" placeholder="Ecrivez votre message" class="form-control {{ $errors->has('content') ? 'is-invalid' : '' }}" id=""></textarea>

                            @if ($errors->has('content'))
                                <div class="invalid-feedback">
                                    {{ implode(',', $errors->get('content')) }}
                                </div>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary">Envoyer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection