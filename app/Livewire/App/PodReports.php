<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class PodReports extends Component
{
    use AccessControl, WithPagination;

    #[Url]
    public $search = '';

    #[Url]
    public ?string $division = null;

    #[Url]
    public ?string $role = null;

    public function mount()
    {
        abort_unless(
            Auth::user()->can('create pod report') ||
                Auth::user()->can('view pod reports'),
            403,
        );
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[Computed]
    public function reports()
    {
        return $this->getPodReportsQuery()
            ->with('recipient.profile')
            ->when($this->division, function ($query) {
                $query->whereHasMorph('reportable', '*', function (
                    $reportableQuery,
                ) {
                    $reportableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            })
            ->when($this->role, function ($query) {
                $models = static::modelsForAdminRoleFilter($this->role);
                if (! empty($models)) {
                    $query->whereIn('reportable_type', $models);
                }
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere(
                            'facility_name',
                            'like',
                            '%'.$this->search.'%',
                        )
                        ->orWhere(
                            'magistrate_name',
                            'like',
                            '%'.$this->search.'%',
                        )
                        ->orWhere('pod', 'like', '%'.$this->search.'%')
                        ->orWhere('comments', 'like', '%'.$this->search.'%')
                        ->orWhere('remark', 'like', '%'.$this->search.'%')
                        ->orWhereHas('recipient', function ($recipientQuery) {
                            $recipientQuery
                                ->where(
                                    'email',
                                    'like',
                                    '%'.$this->search.'%',
                                )
                                ->orWhereHas('profile', function (
                                    $profileQuery,
                                ) {
                                    $profileQuery->where(
                                        'name',
                                        'like',
                                        '%'.$this->search.'%',
                                    );
                                });
                        });
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.app.pod-reports');
    }
}
