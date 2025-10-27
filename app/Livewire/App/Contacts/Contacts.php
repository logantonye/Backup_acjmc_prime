<?php

namespace App\Livewire\App\Contacts;

use App\Mail\ContactResponseMail;
use App\Models\Contact;
use App\Notifications\ContactResponseNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Contacts extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $statusFilter = 'all';

    public ?int $selectedContactId = null;

    public string $responseMessage = '';

    public function mount(): void
    {
        $this->authorize('manage contacts');

        $firstContact = Contact::query()->latest()->first();
        if ($firstContact) {
            $this->selectedContactId = $firstContact->id;
            $this->responseMessage = (string) ($firstContact->response_message ?? '');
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

    public function selectContact(int $contactId): void
    {
        $contact = Contact::findOrFail($contactId);

        $this->selectedContactId = $contact->id;
        $this->responseMessage = (string) ($contact->response_message ?? '');
        $this->resetValidation();
    }

    public function sendResponse(): void
    {
        $this->authorize('manage contacts');

        $this->validate([
            'selectedContactId' => ['required', Rule::exists('contacts', 'id')],
            'responseMessage' => ['required', 'string', 'max:2000'],
        ]);

        $contact = Contact::findOrFail($this->selectedContactId);

        if (! $contact->email) {
            $this->addError('responseMessage', 'This contact entry does not include an email address.');

            return;
        }

        Notification::route('mail', $contact->email)
            ->notify(new ContactResponseNotification($contact, $this->responseMessage));

        $contact->update([
            'response_message' => $this->responseMessage,
            'responded_at' => now(),
            'responder_id' => auth()->id(),
        ]);

        $this->responseMessage = (string) $contact->response_message;

        flash()->success('Response sent successfully.');
    }

    public function clearSelection(): void
    {
        $this->selectedContactId = null;
        $this->responseMessage = '';
        $this->resetValidation();
    }

    public function render()
    {
        $contacts = Contact::query()
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter === 'pending', fn($query) => $query->whereNull('responded_at'))
            ->when($this->statusFilter === 'responded', fn($query) => $query->whereNotNull('responded_at'))
            ->latest()
            ->paginate(20);

        $selectedContact = null;
        if ($this->selectedContactId) {
            $selectedContact = Contact::with(['responder.profile'])->find($this->selectedContactId);

            if (! $selectedContact) {
                $this->clearSelection();
            }
        }

        return view('livewire.app.contacts.contacts', [
            'contacts' => $contacts,
            'selectedContact' => $selectedContact,
        ]);
    }
}
