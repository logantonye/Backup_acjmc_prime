<?php

namespace App\Livewire\App\Returns;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $return;

    public function mount(int $id)
    {
        if (
            Auth::user()->cannot('view returns') &&
            Auth::user()->cannot('create return')
        ) {
            abort(403);
        }
        $this->return = $this->getReturnsQuery()
            ->with([
                'type',
                'files',
                'returnable' => ['user'],
                'cases' => fn ($query) => $query
                    ->withPivot(['section_type', 'category_type'])
                    ->with('category'),
                'courtCases' => fn ($query) => $query
                    ->withPivot(['section_type', 'category_type'])
                    ->with('category'),
            ])
            ->findOrFail($id);
        if (
            $this->return->returnable_type != Auth::user()->profileable_type &&
            Auth::id() != $this->return->returnable->user->id
        ) {
            if ($this->return->status != 'viewed') {
                $this->return->returnable->notifications()->create([
                    'title' => 'Return Viewed',
                    'message' => 'Your return for the period "'.
                        $this->return->started_at->format('M Y').
                        ' - '.
                        $this->return->ended_at->format('M Y').
                        '" has been viewed by '.
                        Auth::user()->profile->fullName(),
                    'link' => route('returns.detail', [
                        'id' => $this->return->id,
                    ]),
                ]);
                $this->return->update([
                    'status' => 'viewed',
                ]);
            }
        }
    }

    public function render()
    {
        return view('livewire.app.returns.detail');
    }
}
