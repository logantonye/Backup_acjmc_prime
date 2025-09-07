<?php

namespace App\Livewire\App;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;

class Suspects extends Component
{
    use AccessControl, WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $filter = 'all';

    public function mount()
    {
        $this->authorize('view suspects');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->resetPage();
    }

    #[On('new_suspect_added')]
    public function updateSuspects($suspect)
    {
        dd($suspect);
        unset($this->suspects);
    }

    #[Computed()]
    public function suspects()
    {
        return $this->getSuspectsQuery()
            ->with(['status', 'images'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%' . $this->search . '%';
                    $q->where('fname', 'like', $searchTerm)
                        ->orWhere('lname', 'like', $searchTerm)
                        ->orWhere('mname', 'like', $searchTerm)
                        ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm])
                        ->orWhereRaw("CONCAT(fname, ' ', mname, ' ', lname) like ?", [$searchTerm]);
                });
            })
            // ->when($this->filter === 'defendant', function ($query) {
            //     $query->whereHas('status', function ($q) {
            //         $q->where('name', 'like', '%defendant%');
            //     });
            // })
            ->when($this->filter === 'with_warrant', function ($query) {
                $query->where('arrest_warrant', true);
            })
            ->when($this->filter === 'without_warrant', function ($query) {
                $query->where('arrest_warrant', false);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.app.suspects');
    }
}
