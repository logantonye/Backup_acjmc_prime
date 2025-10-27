<?php

namespace App\Livewire\App\Incidents;

use App\Mail\IncidentResponseMail;
use App\Models\Incident;
use App\Notifications\IncidentResponseNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Incidents extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $statusFilter = 'all';

    public ?int $selectedIncidentId = null;

    public string $responseMessage = '';

    public function mount(): void
    {
        $this->authorize('manage incidents');

        $firstIncident = Incident::query()->latest()->first();
        if ($firstIncident) {
            $this->selectedIncidentId = $firstIncident->id;
            $this->responseMessage = (string) ($firstIncident->response_message ?? '');
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
        $this->clearSelection();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
        $this->clearSelection();
    }

    public function selectIncident(int $incidentId): void
    {
        $incident = Incident::findOrFail($incidentId);

        $this->selectedIncidentId = $incident->id;
        $this->responseMessage = (string) ($incident->response_message ?? '');
        $this->resetValidation();
    }

    public function sendResponse(): void
    {
        $this->authorize('manage incidents');

        $this->validate([
            'selectedIncidentId' => ['required', Rule::exists('incidents', 'id')],
            'responseMessage' => ['required', 'string', 'max:4000'],
        ]);

        $incident = Incident::findOrFail($this->selectedIncidentId);

        if (! $incident->email) {
            $this->addError('responseMessage', 'This incident report does not include an email address.');

            return;
        }

        Notification::route('mail', $incident->email)
            ->notify(new IncidentResponseNotification($incident, $this->responseMessage));

        $incident->update([
            'response_message' => $this->responseMessage,
            'responded_at' => now(),
            'responder_id' => auth()->id(),
        ]);

        $this->responseMessage = (string) $incident->response_message;

        flash()->success('Response sent successfully.');
    }

    public function clearSelection(): void
    {
        $this->selectedIncidentId = null;
        $this->responseMessage = '';
        $this->resetValidation();
    }

    public function render()
    {
        $incidents = Incident::query()
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('first_name', 'like', '%' . $this->search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%')
                        ->orWhere('location', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter === 'pending', fn($query) => $query->whereNull('responded_at'))
            ->when($this->statusFilter === 'responded', fn($query) => $query->whereNotNull('responded_at'))
            ->latest()
            ->paginate(20);

        $selectedIncident = null;
        if ($this->selectedIncidentId) {
            $selectedIncident = Incident::with(['responder.profile', 'files'])->find($this->selectedIncidentId);

            if (! $selectedIncident) {
                $this->clearSelection();
            }
        }

        return view('livewire.app.incidents.incidents', [
            'incidents' => $incidents,
            'selectedIncident' => $selectedIncident,
        ]);
    }
}
