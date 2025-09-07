<?php

namespace App\Livewire\App\Complaints;

use App\Models\Complaint;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;

class Transfer extends Component
{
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
        Auth::user()->profile->notifications()->create([
            'title' => 'Complaint Transferred',
            'message' => 'You have successfully transferred a complaint.',
            'link' => null,
        ]);
        $this->users->firstWhere('id', $this->recipient)?->notifications()->create([
            'title' => 'Complaint Transferred to You',
            'message' => 'A new complaint has been transferred to you.',
            'link' => route('complaints.detail', ['id' => $complaint->id])
        ]);
        $this->reset();
        $this->dispatch('complaint_transferred');
        flash()->success('Complaint was successfully transferred');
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
