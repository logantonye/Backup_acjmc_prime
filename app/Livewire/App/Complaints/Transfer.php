<?php

namespace App\Livewire\App\Complaints;

use App\Concerns\Concerns\Notification;
use App\Models\Complaint;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;

class Transfer extends Component
{
    use Notification;

    public $recipient;

    public function transfer(int $complaint)
    {
        $this->validate();
        $complaint = Complaint::query()->with(['suspects'])->findOrFail($complaint);
        $complaint->update([
            'complaint_id' => $this->recipient,
            'complaint_type' => Auth::user()->profileable_type,
            'complaint_from_id' => Auth::user()->profile->id,
            'complaint_from_type' => Auth::user()->profileable_type,
            'transferred_at' => now(),
        ]);
        $complaint->suspects->each(function ($suspect) {
            $new = $suspect->replicate();
            $new->profile_id = $this->recipient;
            $new->profile_type = Auth::user()->profileable_type;
            $new->save();
        });
        $this->reset();
        $this->dispatch('complaint_transferred');
        $this->choke()->success('Complaint was successfully transferred');
        sweetalert()->success('Complaint successfully transferred');
        $this->redirect(route('dashboard'), navigate: true);
    }

    #[Computed()]
    public function users()
    {
        return Auth::user()->profileable_type::others()
            ->get()
            ->map(function ($user) {
                $user->name = $user->fullName();
                return $user;
            });
    }

    public function render()
    {
        return view('livewire.app.complaints.transfer');
    }

    protected function rules()
    {
        return [
            'recipient' => ['required', 'exists:users,id'],
        ];
    }
}
