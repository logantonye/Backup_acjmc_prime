<?php

namespace App\Livewire\App\Complaints\Create;

use App\Models\Suspect;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Suspects extends Component
{
    public string $search = '';
    public ?string $startDate = null;
    public ?string $endDate = null;
    public string $filter = 'all';
    public array $selected = [1];

    public function mount()
    {
        $this->resetFilters();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->startDate = null;
        $this->endDate = null;
        $this->filter = 'all';
        $this->selected = [];
    }

    public function selectAll()
    {
        $this->selected = $this->getSuspects()->pluck('id')->map(fn($id) => (string) $id)->toArray();
    }

    public function unselectAll()
    {
        $this->selected = [];
    }

    public function toggleFilter($filter)
    {
        $this->filter = $filter;
    }

    public function done()
    {
        if (empty($this->selected)) {
            return;
        }

        $selectedSuspects = Suspect::whereIn('id', $this->selected)->get();
        $this->dispatch('suspects-selected', suspects: $selectedSuspects);
    }

    protected function getSuspects()
    {
        return Suspect::query()
        ->where('user_id', Auth::id())
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('fname', 'like', "%{$this->search}%")
                        ->orWhere('mname', 'like', "%{$this->search}%")
                        ->orWhere('lname', 'like', "%{$this->search}%");
                });
            })
            ->when($this->startDate, fn($query) => $query->whereDate('created_at', '>=', $this->startDate))
            ->when($this->endDate, fn($query) => $query->whereDate('created_at', '<=', $this->endDate))
            ->when($this->filter !== 'all', function ($query) {
                if ($this->filter === 'with_warrant') {
                    $query->where('arrest_warrant', true);
                } elseif ($this->filter === 'without_warrant') {
                    $query->where('arrest_warrant', false);
                }
            })
            ->latest()
            ->get();
    }

    public function render()
    {
        return view('livewire.app.complaints.create.suspects', [
            'suspects' => $this->getSuspects()
        ]);
    }
}
