<?php

namespace App\Livewire\App;

<<<<<<< HEAD
use App\Concerns\AccessControl;
=======
use Illuminate\Database\Eloquent\Collection;
>>>>>>> main
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Reports extends Component
{
<<<<<<< HEAD
    use AccessControl, WithPagination;
=======
    use WithPagination;
>>>>>>> main

    #[Url]
    public string $search = '';

    #[Url]
    public ?string $division = null;

<<<<<<< HEAD
    #[Url]
    public string $tab = 'all';

=======
>>>>>>> main
    public ?string $startDate = null;

    public ?string $endDate = null;

<<<<<<< HEAD
    #[Computed]
    public function divisionName()
    {
        if (! $this->division) {
            return null;
        }
        $user = \App\Models\User::find($this->division);

        return $user?->profile?->fullName();
    }

    public function mount()
    {
        // Allow access if user has report permissions OR view divisions permission
        $hasReportPermission = Auth::user()->can('view reports') || Auth::user()->can('create report');

        if (! $hasReportPermission) {
            // Check if user has view divisions permission as fallback
            abort_unless(Auth::user()->can('view divisions'), 403);
        }

        // If no division is specified and user has view reports permission,
        // default to showing reports from their own division
        if (! $this->division && Auth::user()->can('view reports')) {
            $this->division = Auth::id();
        }

        // If division is specified, default to 'sent' tab since division detail
        // counts reports sent by the division
        if ($this->division && $this->tab === 'all') {
            $this->tab = 'sent';
        }

        // If division is specified, verify user has access to view that division
        if ($this->division) {
            $this->authorize('view divisions');
            $allowedTypes = $this->getAccessControlModels('view divisions');
            abort_if(empty($allowedTypes), 403, 'You do not have access to view this division.');
=======
    public function mount()
    {
        if (Auth::user()->cannot('view reports') && Auth::user()->cannot('create report')) {
            abort(403);
>>>>>>> main
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
        $this->resetPage('received_page');
        $this->resetPage('sent_page');
        $this->resetPage('all_page');
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
        $this->resetPage('received_page');
        $this->resetPage('sent_page');
        $this->resetPage('all_page');
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
        $this->resetPage('received_page');
        $this->resetPage('sent_page');
        $this->resetPage('all_page');
    }

    public function clearDateFilters(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
        $this->resetPage('received_page');
        $this->resetPage('sent_page');
        $this->resetPage('all_page');
    }

    #[Computed]
    public function allReports()
    {
<<<<<<< HEAD
        $receivedReports = collect();
        $sentReports = collect();

        // If viewing a specific division
        if ($this->division) {
            $divisionUser = \App\Models\User::find($this->division);
            if ($divisionUser && $divisionUser->profile) {
                // Get reports sent BY this division
                if (method_exists($divisionUser->profile, 'reports')) {
                    $sentReports = $divisionUser->profile->reports()
                        ->with(['type', 'recipient'])
                        ->when($this->search, function ($query) {
                            $query->where(function ($q) {
                                $searchTerm = '%'.$this->search.'%';
                                $q->where('title', 'like', $searchTerm)
                                    ->orWhere('description', 'like', $searchTerm)
                                    ->orWhere('status', 'like', $searchTerm)
                                    ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                                        $typeQuery->where('name', 'like', $searchTerm);
                                    });
                            });
                        })
                        ->when($this->startDate, function ($query) {
                            $query->whereDate('created_at', '>=', $this->startDate);
                        })
                        ->when($this->endDate, function ($query) {
                            $query->whereDate('created_at', '<=', $this->endDate);
                        })
                        ->selectRaw("*, 'sent' as report_direction")
                        ->get();
                }

                // Get reports received BY this division (reports where this division is the recipient)
                if ($divisionUser->profile && method_exists($divisionUser->profile, 'user')) {
                    $receivedReports = \App\Models\Report::query()
                        ->where('recipient_id', $divisionUser->id)
                        ->with(['type', 'reportable'])
                        ->when($this->search, function ($query) {
                            $query->where(function ($q) {
                                $searchTerm = '%'.$this->search.'%';
                                $q->where('title', 'like', $searchTerm)
                                    ->orWhere('description', 'like', $searchTerm)
                                    ->orWhere('status', 'like', $searchTerm)
                                    ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                                        $typeQuery->where('name', 'like', $searchTerm);
                                    })
                                    ->orWhereHas('reportable', function ($reportableQuery) use ($searchTerm) {
                                        $reportableQuery->where('fname', 'like', $searchTerm)
                                            ->orWhere('lname', 'like', $searchTerm)
                                            ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                                    });
                            });
                        })
                        ->when($this->startDate, function ($query) {
                            $query->whereDate('created_at', '>=', $this->startDate);
                        })
                        ->when($this->endDate, function ($query) {
                            $query->whereDate('created_at', '<=', $this->endDate);
                        })
                        ->selectRaw("*, 'received' as report_direction")
                        ->get();
                }
            }
        } else {
            // Not viewing a specific division - use existing logic
            if (Auth::user()->can('view reports')) {
                $receivedReports = Auth::user()->reports()
                    ->with(['type', 'reportable'])
                    ->when($this->search, function ($query) {
                        $query->where(function ($q) {
                            $searchTerm = '%'.$this->search.'%';
                            $q->where('title', 'like', $searchTerm)
                                ->orWhere('description', 'like', $searchTerm)
                                ->orWhere('status', 'like', $searchTerm)
                                ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                                    $typeQuery->where('name', 'like', $searchTerm);
                                })
                                ->orWhereHas('reportable', function ($reportableQuery) use ($searchTerm) {
                                    $reportableQuery->where('fname', 'like', $searchTerm)
                                        ->orWhere('lname', 'like', $searchTerm)
                                        ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                                });
                        });
                    })
                    ->when($this->startDate, function ($query) {
                        $query->whereDate('created_at', '>=', $this->startDate);
                    })
                    ->when($this->endDate, function ($query) {
                        $query->whereDate('created_at', '<=', $this->endDate);
                    })
                    ->selectRaw("*, 'received' as report_direction")
                    ->get();
            }

            if (Auth::user()->can('create report')) {
                if (method_exists(Auth::user()->profile, 'reports')) {
                    $sentReports = Auth::user()->profile->reports()
                        ->with(['type', 'recipient'])
                        ->when($this->search, function ($query) {
                            $query->where(function ($q) {
                                $searchTerm = '%'.$this->search.'%';
                                $q->where('title', 'like', $searchTerm)
                                    ->orWhere('description', 'like', $searchTerm)
                                    ->orWhere('status', 'like', $searchTerm)
                                    ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                                        $typeQuery->where('name', 'like', $searchTerm);
                                    });
                            });
                        })
                        ->when($this->startDate, function ($query) {
                            $query->whereDate('created_at', '>=', $this->startDate);
                        })
                        ->when($this->endDate, function ($query) {
                            $query->whereDate('created_at', '<=', $this->endDate);
                        })
                        ->selectRaw("*, 'sent' as report_direction")
                        ->get();
                }
            }
=======
        $receivedReports = Auth::user()->reports()
            ->with(['type', 'reportable'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%'.$this->search.'%';
                    $q->where('title', 'like', $searchTerm)
                        ->orWhere('description', 'like', $searchTerm)
                        ->orWhere('status', 'like', $searchTerm)
                        ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                            $typeQuery->where('name', 'like', $searchTerm);
                        })
                        ->orWhereHas('reportable', function ($reportableQuery) use ($searchTerm) {
                            $reportableQuery->where('fname', 'like', $searchTerm)
                                ->orWhere('lname', 'like', $searchTerm)
                                ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                        });
                });
            })
            ->when($this->startDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            })
            ->when($this->division, function ($query) {
                $query->whereHasMorph('reportable', '*', function ($reportableQuery) {
                    $reportableQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('id', $this->division);
                    });
                });
            })
            ->selectRaw("*, 'received' as report_direction")
            ->get();
        $sentReports = new Collection;
        if (Auth::user()->can('create report')) {
            $sentReports = Auth::user()->profile->reports()
                ->with(['type', 'recipient'])
                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $searchTerm = '%'.$this->search.'%';
                        $q->where('title', 'like', $searchTerm)
                            ->orWhere('description', 'like', $searchTerm)
                            ->orWhere('status', 'like', $searchTerm)
                            ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                                $typeQuery->where('name', 'like', $searchTerm);
                            });
                    });
                })
                ->when($this->startDate, function ($query) {
                    $query->whereDate('created_at', '>=', $this->startDate);
                })
                ->when($this->endDate, function ($query) {
                    $query->whereDate('created_at', '<=', $this->endDate);
                })
                ->selectRaw("*, 'sent' as report_direction")
                ->get();
>>>>>>> main
        }

        $allReports = $receivedReports->merge($sentReports)
            ->sortBy('created_at');

        return new \Illuminate\Pagination\LengthAwarePaginator(
            $allReports->forPage(request()->get('all_page', 1), 15),
            $allReports->count(),
            15,
            request()->get('all_page', 1),
            [
                'path' => request()->url(),
                'pageName' => 'all_page',
            ]
        );
    }

    #[Computed]
    public function receivedReports()
    {
<<<<<<< HEAD
        // Get reports based on user's permissions
        if (Auth::user()->can('view reports')) {
            return Auth::user()->reports()
                ->with(['type', 'reportable'])
                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $searchTerm = '%'.$this->search.'%';
                        $q->where('title', 'like', $searchTerm)
                            ->orWhere('description', 'like', $searchTerm)
                            ->orWhere('status', 'like', $searchTerm)
                            ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                                $typeQuery->where('name', 'like', $searchTerm);
                            })
                            ->orWhereHas('reportable', function ($reportableQuery) use ($searchTerm) {
                                $reportableQuery->where('fname', 'like', $searchTerm)
                                    ->orWhere('lname', 'like', $searchTerm)
                                    ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                            });
                    });
                })
                ->when($this->startDate, function ($query) {
                    $query->whereDate('created_at', '>=', $this->startDate);
                })
                ->when($this->endDate, function ($query) {
                    $query->whereDate('created_at', '<=', $this->endDate);
                })
                ->when($this->division, function ($query) {
                    $query->whereHasMorph('reportable', '*', function ($reportableQuery) {
                        $reportableQuery->whereHas('user', function ($userQuery) {
                            $userQuery->where('id', $this->division);
                        });
                    });
                })
                ->orderBy('created_at', 'asc')
                ->paginate(15, ['*'], 'received_page');
        } else {
            // User doesn't have view reports permission but has view divisions
            $divisionUser = \App\Models\User::find($this->division);
            if ($divisionUser && $divisionUser->profile && method_exists($divisionUser->profile, 'reports')) {
                return $divisionUser->profile->reports()
                    ->with(['type', 'reportable'])
                    ->when($this->search, function ($query) {
                        $query->where(function ($q) {
                            $searchTerm = '%'.$this->search.'%';
                            $q->where('title', 'like', $searchTerm)
                                ->orWhere('description', 'like', $searchTerm)
                                ->orWhere('status', 'like', $searchTerm)
                                ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                                    $typeQuery->where('name', 'like', $searchTerm);
                                })
                                ->orWhereHas('reportable', function ($reportableQuery) use ($searchTerm) {
                                    $reportableQuery->where('fname', 'like', $searchTerm)
                                        ->orWhere('lname', 'like', $searchTerm)
                                        ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                                });
                        });
                    })
                    ->when($this->startDate, function ($query) {
                        $query->whereDate('created_at', '>=', $this->startDate);
                    })
                    ->when($this->endDate, function ($query) {
                        $query->whereDate('created_at', '<=', $this->endDate);
                    })
                    ->orderBy('created_at', 'asc')
                    ->paginate(15, ['*'], 'received_page');
            }

            // Return empty paginator if no access
            return new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                15,
                1,
                ['path' => request()->url(), 'pageName' => 'received_page']
            );
        }
=======
        return Auth::user()->reports()
            ->with(['type', 'reportable'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%'.$this->search.'%';
                    $q->where('title', 'like', $searchTerm)
                        ->orWhere('description', 'like', $searchTerm)
                        ->orWhere('status', 'like', $searchTerm)
                        ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                            $typeQuery->where('name', 'like', $searchTerm);
                        })
                        ->orWhereHas('reportable', function ($reportableQuery) use ($searchTerm) {
                            $reportableQuery->where('fname', 'like', $searchTerm)
                                ->orWhere('lname', 'like', $searchTerm)
                                ->orWhereRaw("CONCAT(fname, ' ', lname) like ?", [$searchTerm]);
                        });
                });
            })
            ->when($this->startDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            })
            ->orderBy('created_at', 'asc')
            ->paginate(15, ['*'], 'received_page');
>>>>>>> main
    }

    #[Computed]
    public function sentReports()
    {
<<<<<<< HEAD
        // If filtering by division, get reports sent from that division
        if ($this->division) {
            $divisionUser = \App\Models\User::find($this->division);
            if ($divisionUser && $divisionUser->profile && method_exists($divisionUser->profile, 'reports')) {
                return $divisionUser->profile->reports()
                    ->with(['type', 'recipient'])
                    ->when($this->search, function ($query) {
                        $query->where(function ($q) {
                            $searchTerm = '%'.$this->search.'%';
                            $q->where('title', 'like', $searchTerm)
                                ->orWhere('description', 'like', $searchTerm)
                                ->orWhere('status', 'like', $searchTerm)
                                ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                                    $typeQuery->where('name', 'like', $searchTerm);
                                });
                        });
                    })
                    ->when($this->startDate, function ($query) {
                        $query->whereDate('created_at', '>=', $this->startDate);
                    })
                    ->when($this->endDate, function ($query) {
                        $query->whereDate('created_at', '<=', $this->endDate);
                    })
                    ->orderBy('created_at', 'asc')
                    ->paginate(15, ['*'], 'sent_page');
            }

            // Return empty paginator if division not found or profile doesn't have reports
            return new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                15,
                1,
                ['path' => request()->url(), 'pageName' => 'sent_page']
            );
        }

        // Default: get reports sent by current user's profile (only if they can create reports)
        if (Auth::user()->can('create report') && method_exists(Auth::user()->profile, 'reports')) {
            return Auth::user()->profile->reports()
                ->with(['type', 'recipient'])
                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $searchTerm = '%'.$this->search.'%';
                        $q->where('title', 'like', $searchTerm)
                            ->orWhere('description', 'like', $searchTerm)
                            ->orWhere('status', 'like', $searchTerm)
                            ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                                $typeQuery->where('name', 'like', $searchTerm);
                            });
                    });
                })
                ->when($this->startDate, function ($query) {
                    $query->whereDate('created_at', '>=', $this->startDate);
                })
                ->when($this->endDate, function ($query) {
                    $query->whereDate('created_at', '<=', $this->endDate);
                })
                ->orderBy('created_at', 'asc')
                ->paginate(15, ['*'], 'sent_page');
        }

        // Return empty paginator if user can't create reports
        return new \Illuminate\Pagination\LengthAwarePaginator(
            collect(),
            0,
            15,
            1,
            ['path' => request()->url(), 'pageName' => 'sent_page']
        );
=======
        return Auth::user()->profile->reports()
            ->with(['type', 'recipient'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $searchTerm = '%'.$this->search.'%';
                    $q->where('title', 'like', $searchTerm)
                        ->orWhere('description', 'like', $searchTerm)
                        ->orWhere('status', 'like', $searchTerm)
                        ->orWhereHas('type', function ($typeQuery) use ($searchTerm) {
                            $typeQuery->where('name', 'like', $searchTerm);
                        });
                });
            })
            ->when($this->startDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            })
            ->when($this->division, function ($query) {
                $query->where('reportable_id', function ($subQuery) {
                    $subQuery->select('profileable_id')
                        ->from('users')
                        ->where('id', $this->division)
                        ->limit(1);
                })
                    ->where('reportable_type', function ($subQuery) {
                        $subQuery->select('profileable_type')
                            ->from('users')
                            ->where('id', $this->division)
                            ->limit(1);
                    });
            })
            ->orderBy('created_at', 'asc')
            ->paginate(15, ['*'], 'sent_page');
>>>>>>> main
    }

    public function render()
    {
        return view('livewire.app.reports');
    }
}
