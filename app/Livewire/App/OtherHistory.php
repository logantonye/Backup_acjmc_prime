<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\HistoryCategory;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class OtherHistory extends Component
{
    use AccessControl, WithPagination;

    #[Url]
    public string $selectedCategory = '';

    #[Url]
    public string $startDate = '';

    #[Url]
    public string $endDate = '';

    #[Url]
    public string $search = '';

    public function mount()
    {
        $this->authorize('view history');
    }

    public function updatedSelectedCategory(): void
    {
        $this->resetPage();
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['selectedCategory', 'startDate', 'endDate', 'search']);
        $this->resetPage();
    }

    #[Computed]
    public function histories()
    {
        return $this->getHistoriesQuery()
            ->with(['category', 'historyable'])
            ->where(function ($query) {
                // Exclude current user's own history
                $currentProfileType = get_class(Auth::user()->profile);
                $currentProfileId = Auth::user()->profile->id;

                $query->where('historyable_type', '!=', $currentProfileType)
                    ->orWhere(function ($subQuery) use ($currentProfileType, $currentProfileId) {
                        $subQuery->where('historyable_type', $currentProfileType)
                            ->where('historyable_id', '!=', $currentProfileId);
                    });
            })
            ->when($this->selectedCategory, function ($query) {
                $query->where('history_category_id', $this->selectedCategory);
            })
            ->when($this->startDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('description', 'like', '%' . $this->search . '%')
                        ->orWhereHas('category', function ($categoryQuery) {
                            $categoryQuery->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->latest()
            ->paginate(10);
    }

    #[Computed()]
    public function categories()
    {
        return HistoryCategory::all();
    }

    public function render()
    {
        return view('livewire.app.other-history');
    }
}
