<?php

namespace App\Livewire\App\LegalAdvices;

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

    public $date_filed;

    public $court_filed;

    public $charge_number;

    public $status = null;

    public function mount(int $id)
    {
        abort_if(Auth::user()->cannot('send legal advice')
            && Auth::user()->cannot('forward legal advice')
            && Auth::user()->cannot('receive legal advice')
            && Auth::user()->cannot('view legal advice'), 403);
        if (Auth::user()->can('forward legal advice')) {
            $query = Auth::user()->profile->legalAdvices()
                ->where('sent_at', '!=', null);
        } elseif (Auth::user()->can('receive legal advice')) {
            $query = Auth::user()->profile->legalAdvices()
                ->where('forwarded_at', '!=', null);
        } elseif (Auth::user()->can('send legal advice')) {
            $query = Auth::user()->profile->legalAdvices();
        } else {
            $query = $this->getLegalAdvicesQuery();
        }
        $this->advice = $query
            ->with(['parties', 'forwardable', 'receivable', 'sendable', 'status'])
            ->findOrFail($id);
    }

    public function send()
    {
        abort_unless(Auth::user()->can('send legal advice'), 403);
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
            $informationFiled = Auth::user()->profile->informationFiles()->create([
                'remand_application_number' => $this->advice->remand_application_number,
                'ccr_number' => $this->advice->ccr_number,
                'offences' => $this->advice->offences,
                'section_of_law' => $this->advice->section_of_law,
                'magistrate_name' => $this->advice->magistrate_name,
                'court_name' => $this->advice->court_name,
                'court_number' => $this->advice->court_number,
                'magisterial_district' => $this->advice->magisterial_district,
                'filed_at' => $this->date_filed,
                'court_filed' => $this->court_filed,
                'charge_number' => $this->charge_number,
            ]);
            $informationFiled->parties()->attach($this->advice->parties->pluck('id'));
            $this->advice->update([
                'status_id' => $this->status,
            ]);
            flash()->success('Information Filed Successfully');

            return;
        }
        $this->advice->update([
            'sent_at' => now(),
            'status_id' => $this->status,
        ]);
        $this->advice->forwardable->notifications()->create([
            'message' => "{$this->advice->sendable->fullName()} has sent legal advice to you",
            'title' => 'Legal Advice Received',
            'link' => route('legal-advices.detail', ['id' => $this->advice->id]),
        ]);
        flash()->success("Legal Advice successfully sent to {$this->advice->forwardable->fullName()}");
    }

    public function forward()
    {
        abort_unless(Auth::user()->can('forward legal advice'), 403);
        $this->advice->update([
            'forwarded_at' => now(),
            'forwardable_acknowledged' => true,
        ]);
        $this->advice->receivable->notifications()->create([
            'message' => "{$this->advice->forwardable->fullName()} has forwarded legal advice to you",
            'title' => 'Legal Advice Received',
            'link' => route('legal-advices.detail', ['id' => $this->advice->id]),
        ]);
        $this->advice->sendable->notifications()->create([
            'message' => "{$this->advice->forwardable->fullName()} has acknowledged legal advice you sent",
            'title' => 'Legal Advice Acknowledged',
            'link' => route('legal-advices.detail', ['id' => $this->advice->id]),
        ]);
        flash()->success("Legal Advice successfully forwarded to {$this->advice->receivable->fullName()}");
    }

    public function acknowledge()
    {
        abort_unless(Auth::user()->can('receive legal advice'), 403);
        $this->advice->update([
            'received_at' => now(),
            'receivable_acknowledged' => true,
        ]);
        $this->advice->forwardable->notifications()->create([
            'message' => "{$this->advice->receivable->fullName()} has acknowledged legal advice you sent",
            'title' => 'Legal Advice Acknowledged',
            'link' => route('legal-advices.detail', ['id' => $this->advice->id]),
        ]);
        flash()->success('Legal Advice successfully acknowledged');
    }

    #[Computed()]
    public function statuses()
    {
        return LegalAdviceStatus::all(['id', 'name']);
    }

    public function render()
    {
        return view('livewire.app.legal-advices.detail');
    }
}
