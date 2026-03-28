<?php

namespace App\Livewire\App\DppLegalAdvices;

use App\Concerns\AccessControl;
use App\LegalAdviceStatus as AppLegalAdviceStatus;
use App\Models\LegalAdviceStatus;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $advice;

    public $status = null;

    public $date_filed;

    public $court_filed;

    public $charge_number;

    public function mount(int $id)
    {
        abort_if(Auth::user()->cannot('send dpp legal advice')
            && Auth::user()->cannot('receive dpp legal advice')
            && Auth::user()->cannot('view dpp legal advice'), 403);

        if (Auth::user()->can('receive dpp legal advice')) {
            $query = Auth::user()->profile->dppLegalAdvices()
                ->where('sent_at', '!=', null);
        } elseif (Auth::user()->can('send dpp legal advice')) {
            $query = Auth::user()->profile->dppLegalAdvices();
        } else {
            $query = $this->getDppLegalAdvicesQuery();
        }
        $this->advice = $query
            ->with(['suspects', 'receivable', 'sendable', 'status'])
            ->findOrFail($id);
        // dd($this->advice);
    }

    public function send()
    {
        abort_unless(Auth::user()->can('send dpp legal advice'), 403);
        if (is_null($this->status)) {
            flash()->error(message: 'Select status and try again', title: 'Send failed');

            return;
        }
        if ($this->status == AppLegalAdviceStatus::INDICTED->value) {
            $this->validate([
                'date_filed' => ['required'],
                'court_filed' => ['required'],
                'charge_number' => ['required'],
            ]);
<<<<<<< HEAD

            Auth::user()->profile->dppInformationFiles()->updateOrCreate(
                [
                    'ccr_number' => $this->advice->ccr_number,
                    'receivable_id' => $this->advice->receivable_id,
                    'receivable_type' => $this->advice->receivable_type,
                ],
                [
                    'complainant' => $this->advice->complainant,
                    'ipo' => $this->advice->ipo,
                    'filed_at' => $this->date_filed,
                    'court_filed' => $this->court_filed,
                    'charge_number' => $this->charge_number,
                ]
            );

            $informationFiled = Auth::user()->profile->dppInformationFiles()
                ->where('ccr_number', $this->advice->ccr_number)
                ->where('receivable_id', $this->advice->receivable_id)
                ->where('receivable_type', $this->advice->receivable_type)
                ->first();

            $informationFiled->suspects()->sync($this->advice->suspects->pluck('id'));
=======
            $informationFiled = Auth::user()->profile->dppInformationFiles()->create([
                'ccr_number' => $this->advice->ccr_number,
                'complainant' => $this->advice->complainant,
                'ipo' => $this->advice->ipo,
                'filed_at' => $this->date_filed,
                'court_filed' => $this->court_filed,
                'charge_number' => $this->charge_number,
            ]);
            $informationFiled->suspects()->attach($this->advice->suspects->pluck('id'));
>>>>>>> main
        }
        $this->advice->update([
            'sent_at' => now(),
            'status_id' => $this->status,
        ]);
<<<<<<< HEAD
        $this->advice->refresh();
        $this->dispatch('closeStatusModal');
=======
>>>>>>> main
        $this->advice->receivable->notifications()->create([
            'message' => "{$this->advice->sendable->fullName()} has sent legal advice to you",
            'title' => 'Legal Advice Received',
            'link' => route('dpp-legal-advices.detail', ['id' => $this->advice->id]),
        ]);
        flash()->success("Legal Advice successfully sent to {$this->advice->receivable->fullName()}");
    }

    public function acknowledge()
    {
        abort_unless(Auth::user()->can('receive dpp legal advice'), 403);
        $this->advice->update([
            'received_at' => now(),
            'receivable_acknowledged' => true,
        ]);
        $this->advice->sendable->notifications()->create([
            'message' => "{$this->advice->receivable->fullName()} has acknowledged legal advice you sent",
            'title' => 'Legal Advice Acknowledged',
            'link' => route('dpp-legal-advices.detail', ['id' => $this->advice->id]),
        ]);
        flash()->success('Legal Advice successfully acknowledged');
    }

    #[Computed()]
<<<<<<< HEAD
    public function informationFiled()
    {
        return Auth::user()->profile->dppInformationFiles()
            ->where('ccr_number', $this->advice->ccr_number)
            ->where('receivable_id', $this->advice->receivable_id)
            ->where('receivable_type', $this->advice->receivable_type)
            ->first();
    }

    #[Computed()]
=======
>>>>>>> main
    public function statuses()
    {
        return LegalAdviceStatus::all(['id', 'name']);
    }

    public function render()
    {
        return view('livewire.app.dpp-legal-advices.detail');
    }
}
