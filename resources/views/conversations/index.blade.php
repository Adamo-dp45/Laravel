@extends('base')

@section('title', 'Conversations | Laravel')

@section('content')
<div class="container my-4">
    <div class="row">
        <div class="col-md-3">
            @include('conversations.users', ['users' => $users, 'unread' => $unread])
        </div>
        <div class="col-md-8">
        </div>
    </div>
</div>

<div 
    id="cvs"
    data-base="{{ route('conversations', [], false) }}"
    data-user="{{ Auth::user()->id }}"
></div> {{-- Dans 'route' on a mis 'false' pour avoir le chemin relatif --}}
@endsection