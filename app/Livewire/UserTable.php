<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class UserTable extends Component
{
    use WithPagination; // Permet de rendre la pagination dynamique

    public string $search = '';

    #[Locked] // On ne veut pas qu'il soit modifiable depuis l'extérieur
    #[Url] // Pour qu'une propriété passe par l'url
    #[Validate("in:name,email")] // Valider les données de l'url, ici on veut que ça soit name ou email
    public string $sortField = 'name';

    #[Locked]
    #[Url]
    #[Validate("in:ASC,DESC")]
    public string $sortDir = 'ASC';

    private array $sortableFields = ['name', 'email']; // Permet de limiter les champs filtrable

    // public function skipMount()
    // {
    // }

    /**
     * Pour valider les propriété - #[Validate]
     */
    public function mount()
    {
        try {
            $this->validate();
        } catch(\Exception $e) {
            $this->sortDir = 'ASC';
            $this->sortField = 'name';
        }
    }

    public function sortBy(string $sortField)
    {
        if(!in_array($sortField, $this->sortableFields)) {
            return;
        }

        $this->resetPage(); // Permet de venir à la page initial - WithPagination

        if($sortField === $this->sortField) {
            $this->sortDir = $this->sortDir === 'ASC' ? 'DESC' : 'ASC';
        } else {
            $this->sortDir = 'ASC';
            $this->sortField = $sortField;
        }
    }

    /**
     * Permet de spécifier comment rendre un composant
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        // $query = User::orderBy('name', 'ASC');
        $query = User::orderBy($this->sortField, $this->sortDir);
        if($this->search) {
            $query = $query->whereLike('name', '%'. $this->search .'%');
        }

        return view('livewire.user-table', [
            'users' => $query->paginate(10)
        ]);
    }
}
