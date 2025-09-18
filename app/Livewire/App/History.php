<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\HistoryCategory;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class History extends Component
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

    #[Computed()]
    public function ownerHistory()
    {
        return Auth::user()->profile->histories()
            ->with(['category'])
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

    #[Computed]
    public function histories()
    {
        // This is now just an alias for ownerHistory to maintain backward compatibility
        return $this->ownerHistory;
    }

    #[Computed()]
    public function canViewOthersHistory(): bool
    {
        return !empty($this->getAccessControlModels('view history'));
    }

    #[Computed()]
    public function categories()
    {
        return HistoryCategory::all();
    }

    public function render()
    {
        return view('livewire.app.history');
    }
}
