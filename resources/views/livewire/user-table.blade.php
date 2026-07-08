<div class="container">
    <h1>Utilisateurs - Livewire</h1>
    <input type="text" class="form-control mb-2" wire:model.blur="search"> {{-- search : public string search de ma class
        wire:model : Quand le formulaire va être poster
            .blur : Quand on vas quitter le champ
            .live : Fais la recherche en live
                .debounce.500ms : N'envoi pas une modif tous le temps mais attent 500ms
    --}}
    <table class="table table-striped">
        <thead>
            <tr>
                <th wire:click="sortBy('name')">
                    Nom
                    @if ($sortField === 'name')
                        {{ $sortDir === 'ASC' ? '^' : 'v' }}
                    @endif
                </th> {{-- Va appeller 'sortBy' avec le champ name
                    wire:click : Au clic
                --}}
                <th wire:click="sortBy('email')">
                    Email
                    @if ($sortField === 'email')
                        {{ $sortDir === 'ASC' ? '^' : 'v' }}
                    @endif
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $users->links() }}
</div>
