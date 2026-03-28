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

<<<<<<< HEAD
    public $receivable_id = null;

=======
>>>>>>> main
    public function mount(int $id)
    {
        abort_if(Auth::user()->cannot('send legal advice')
            && Auth::user()->cannot('forward legal advice')
            && Auth::user()->cannot('receive legal advice')
            && Auth::user()->cannot('view legal advice'), 403);
<<<<<<< HEAD
        $profile = Auth::user()->profile;
        if (Auth::user()->can('forward legal advice') || Auth::user()->can('receive legal advice') || Auth::user()->can('send legal advice')) {
            $query = \App\Models\LegalAdvice::where(function ($q) use ($profile) {
                $q->where(function ($sq) use ($profile) {
                    $sq->where('forwardable_id', $profile->id)
                        ->where('forwardable_type', get_class($profile));
                })->orWhere(function ($sq) use ($profile) {
                    $sq->where('receivable_id', $profile->id)
                        ->where('receivable_type', get_class($profile));
                })->orWhere(function ($sq) use ($profile) {
                    $sq->where('sendable_id', $profile->id)
                        ->where('sendable_type', get_class($profile));
                });
            });

            if (Auth::user()->can('forward legal advice')) {
                $query->where('sent_at', '!=', null);
            } elseif (Auth::user()->can('receive legal advice')) {
                $query->where('forwarded_at', '!=', null);
            }
        } else {
            $query = $this->getLegalAdvicesQuery();
        }

        $this->advice = $query
            ->with(['parties', 'forwardable', 'receivable', 'sendable', 'status'])
            ->findOrFail($id);

        $this->resolveTargetCourt();
=======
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
>>>>>>> main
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
<<<<<<< HEAD
                'receivable_id' => ['required'],
            ]);

            Auth::user()->profile->informationFiles()->updateOrCreate(
                [
                    'ccr_number' => $this->advice->ccr_number,
                    'remand_application_number' => $this->advice->remand_application_number,
                ],
                [
                    'offences' => $this->advice->offences,
                    'section_of_law' => $this->advice->section_of_law,
                    'magistrate_name' => $this->advice->magistrate_name,
                    'court_name' => $this->advice->court_name,
                    'court_number' => $this->advice->court_number,
                    'magisterial_district' => $this->advice->magisterial_district,
                    'filed_at' => $this->date_filed,
                    'court_filed' => $this->court_filed,
                    'charge_number' => $this->charge_number,
                ]
            );

            $informationFiled = Auth::user()->profile->informationFiles()
                ->where('ccr_number', $this->advice->ccr_number)
                ->where('remand_application_number', $this->advice->remand_application_number)
                ->first();

            $informationFiled->parties()->sync($this->advice->parties->pluck('id'));

            $this->advice->update([
                'receivable_id' => $this->receivable_id,
                'receivable_type' => \App\Models\Profiles\MagistrateCourt::class,
            ]);
=======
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
>>>>>>> main
        }
        $this->advice->update([
            'sent_at' => now(),
            'status_id' => $this->status,
        ]);
<<<<<<< HEAD
        $this->advice->refresh();
        $this->dispatch('closeStatusModal');

        $senderName = $this->advice->sendable?->fullName() ?? 'DPP';

        if ($this->advice->forwardable) {
            $this->advice->forwardable->notifications()->create([
                'message' => "{$senderName} has sent legal advice to you",
                'title' => 'Legal Advice Received',
                'link' => route('legal-advices.detail', ['id' => $this->advice->id]),
            ]);
        }

        if ($this->advice->receivable) {
            $this->advice->receivable->notifications()->create([
                'message' => "{$senderName} has sent legal advice to you",
                'title' => 'Legal Advice Received',
                'link' => route('legal-advices.detail', ['id' => $this->advice->id]),
            ]);
        }

        flash()->success('Legal Advice successfully sent to '.($this->advice->forwardable?->fullName() ?? $this->advice->receivable?->fullName() ?? 'recipient'));
=======
        $this->advice->forwardable->notifications()->create([
            'message' => "{$this->advice->sendable->fullName()} has sent legal advice to you",
            'title' => 'Legal Advice Received',
            'link' => route('legal-advices.detail', ['id' => $this->advice->id]),
        ]);
        flash()->success("Legal Advice successfully sent to {$this->advice->forwardable->fullName()}");
>>>>>>> main
    }

    public function forward()
    {
        abort_unless(Auth::user()->can('forward legal advice'), 403);
<<<<<<< HEAD
        $this->resolveTargetCourt();
        if ($this->advice->status_id == AppLegalAdviceStatus::INDICTED->value || $this->advice->status_id == AppLegalAdviceStatus::CHARGED_FOR_LESSER_OFFENCE->value) {
            if ($this->advice->receivable_type == \App\Models\Profiles\ChiefRegistrar::class || is_null($this->advice->receivable_id)) {
                if ($this->receivable_id) {
                    $this->advice->update([
                        'receivable_id' => $this->receivable_id,
                        'receivable_type' => \App\Models\Profiles\MagistrateCourt::class,
                    ]);
                }
            }
        }
=======
>>>>>>> main
        $this->advice->update([
            'forwarded_at' => now(),
            'forwardable_acknowledged' => true,
        ]);
<<<<<<< HEAD
        if ($this->advice->receivable) {
            $senderName = $this->advice->forwardable?->fullName() ?? 'DPP';
            $this->advice->receivable->notifications()->create([
                'message' => "{$senderName} has forwarded legal advice to you",
                'title' => 'Legal Advice Received',
                'link' => route('legal-advices.detail', ['id' => $this->advice->id]),
            ]);
        }
        if ($this->advice->forwardable) {
            $senderName = $this->advice->forwardable?->fullName() ?? 'DPP';
            $this->advice->sendable->notifications()->create([
                'message' => "{$senderName} has acknowledged legal advice you sent",
                'title' => 'Legal Advice Acknowledged',
                'link' => route('legal-advices.detail', ['id' => $this->advice->id]),
            ]);
        }
        flash()->success('Legal Advice successfully forwarded to '.($this->advice->receivable?->fullName() ?? 'recipient'));
=======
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
>>>>>>> main
    }

    public function acknowledge()
    {
        abort_unless(Auth::user()->can('receive legal advice'), 403);
        $this->advice->update([
            'received_at' => now(),
            'receivable_acknowledged' => true,
        ]);
<<<<<<< HEAD
        if ($this->advice->forwardable) {
            $recipientName = $this->advice->receivable?->fullName() ?? 'Recipient';
            $this->advice->forwardable->notifications()->create([
                'message' => "{$recipientName} has acknowledged legal advice you sent",
                'title' => 'Legal Advice Acknowledged',
                'link' => route('legal-advices.detail', ['id' => $this->advice->id]),
            ]);
        }
        flash()->success('Legal Advice successfully acknowledged');
    }

    protected function resolveTargetCourt(): void
    {
        if ($this->advice->receivable_type == \App\Models\Profiles\MagistrateCourt::class && ! is_null($this->advice->receivable_id)) {
            $this->receivable_id = $this->advice->receivable_id;

            return;
        }

        if (empty($this->advice->court_name)) {
            return;
        }

        // Try to match court_name string to a MagistrateCourt profile
        $court = \App\Models\Profiles\MagistrateCourt::where('name', 'like', '%'.$this->advice->court_name.'%')->first();

        if ($court) {
            $this->advice->update([
                'receivable_id' => $court->id,
                'receivable_type' => \App\Models\Profiles\MagistrateCourt::class,
            ]);
            $this->receivable_id = $court->id;
            $this->advice->refresh();
        }
    }

    #[Computed()]
    public function informationFiled()
    {
        return Auth::user()->profile->informationFiles()
            ->where('ccr_number', $this->advice->ccr_number)
            ->where('remand_application_number', $this->advice->remand_application_number)
            ->first();
    }

=======
        $this->advice->forwardable->notifications()->create([
            'message' => "{$this->advice->receivable->fullName()} has acknowledged legal advice you sent",
            'title' => 'Legal Advice Acknowledged',
            'link' => route('legal-advices.detail', ['id' => $this->advice->id]),
        ]);
        flash()->success('Legal Advice successfully acknowledged');
    }

>>>>>>> main
    #[Computed()]
    public function statuses()
    {
        return LegalAdviceStatus::all(['id', 'name']);
    }

<<<<<<< HEAD
    #[Computed()]
    public function courts()
    {
        return \App\Models\Profiles\MagistrateCourt::all(['id', 'name']);
    }

=======
>>>>>>> main
    public function render()
    {
        return view('livewire.app.legal-advices.detail');
    }
}
