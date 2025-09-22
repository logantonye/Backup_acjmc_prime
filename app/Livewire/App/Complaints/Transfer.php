<?php

namespace App\Livewire\App\Complaints;

use App\Concerns\AccessControl;
use App\HistoryCategory;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Transfer extends Component
{
    use AccessControl;

    public $recipient;

    public function transfer(int $complaint)
    {
        $this->validate();
        $complaint = Complaint::query()->with(['suspects'])->findOrFail($complaint);
        $recipient = $this->users->firstWhere('id', $this->recipient);
        $complaint->update([
            'complaint_id' => $this->recipient,
            'complaint_type' => $recipient->profileable_type,
            'complaint_from_id' => Auth::user()->profileable_id,
            'complaint_from_type' => Auth::user()->profileable_type,
            'transferred_at' => now(),
        ]);
        $complaint->suspects->each(function ($suspect) use ($recipient) {
            $suspect->update([
                'profile_id' => $recipient->profileable_id,
                'profile_type' => $recipient->profileable_type,
                // 'creator_id' => Auth::user()->profileable_id,
                // 'creator_type' => Auth::user()->profileable_type,
            ]);
            // $new = $suspect->replicate();
            // $new->profile_id = $this->recipient->profileable_id;
            // $new->profile_type = $recipient->profileable_type;
            // $new->save();
            // if ($suspect->images->isNotEmpty()) {
            //     $suspect->images->each(function ($image) use ($new) {
            //         $new->images->create([
            //             'path' => $image->path,
            //         ]);
            //     });
            // }
        });
        Auth::user()->profile->notifications()->create([
            'title' => 'Complaint Transferred',
            'message' => 'You have successfully transferred a complaint to ' . $recipient?->profile->fullName() . '.',
            'link' => null,
        ]);
        $recipient?->profile->notifications()->create([
            'title' => 'Complaint Transferred to You',
            'message' => 'A new complaint has been transferred to you from ' . Auth::user()->profile->fullName() . '.',
            'link' => route('complaints.detail', ['id' => $complaint->id]),
        ]);
        Auth::user()->profile->histories()->create([
            'history_category_id' => HistoryCategory::COMPLAINT_MANAGEMENT->value,
            'description' => "Transferred a complaint with the title '{$complaint->title}' to " . $recipient?->profile->fullName() . '.',
        ]);
        $recipient?->profile->histories()->create([
            'history_category_id' => HistoryCategory::COMPLAINT_MANAGEMENT->value,
            'description' => "Received a transferred complaint with the title '{$complaint->title}' from " . Auth::user()->profile->fullName() . '.',
        ]);
        $this->reset();
        $this->dispatch('complaint_transferred');
        sweetalert()->success('Complaint successfully transferred');
        $this->redirect(route('dashboard'), navigate: true);
    }

    #[Computed()]
    public function users()
    {
        return User::query()->others()
            ->whereIn('profileable_type', $this->getAccessControlModels('transfer complaints'))
            ->get()
            ->map(function ($user) {
                $user->name = $user->profile->fullName();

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
