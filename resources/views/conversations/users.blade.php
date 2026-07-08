<div class="list-group">
    @foreach ($users as $user)
    <div class="list-group-item d-flex justify-content-between align-items-center">
        <a style="text-decoration: none;" href="{{ route('conversations.show', $user->id) }}">
            {{ $user->name }}

            @if(isset($unread[$user->id]))
            <span class="bg-primary badge">{{ $unread[$user->id] }}</span>
            @endif
        </a>
    </div>
    @endforeach
</div>