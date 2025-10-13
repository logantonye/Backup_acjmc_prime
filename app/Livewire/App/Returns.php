<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Returns extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public ?string $division = null;

    public function mount()
    {
        if (Auth::user()->cannot('view returns') && Auth::user()->cannot('create return')) {
            abort(403);
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function receivedReturns()
    {
        return Auth::user()->returns()
            ->with(['type', 'returnable'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%' . $this->search . '%';
                    $q->where('returns.title', 'like', $searchTerm)
                        ->orWhere('returns.status', 'like', $searchTerm)
                        ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                            $typeQuery->where('return_types.name', 'like', $searchTerm);
                        })
                        ->orWhereHas('returnable', function ($returnableQuery) use ($searchTerm) {
                            $returnableQuery->where('fname', 'like', $searchTerm)
                                ->orWhere('lname', 'like', $searchTerm)
                                ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                        });
                });
            })
            ->latest()
            ->paginate(15, ['*'], 'received_page');
    }

    #[Computed]
    public function sentReturns()
    {
        return Auth::user()->profile->returns()
            ->with(['type', 'recipient'])
            ->when($this->division, function ($query) {
                $query->whereHasMorph('returnable', '*', function ($returnableQuery) {
                    $returnableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%' . $this->search . '%';
                    $q->where('returns.title', 'like', $searchTerm)
                        ->orWhere('returns.status', 'like', $searchTerm)
                        ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                            $typeQuery->where('return_types.name', 'like', $searchTerm);
                        });
                });
            })
            ->latest()
            ->paginate(15, ['*'], 'sent_page');
    }

    public function render()
    {
        return view('livewire.app.returns');
    }
}
