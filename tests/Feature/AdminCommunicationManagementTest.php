<?php

use App\Livewire\App\Contacts\Contacts as ContactsComponent;
use App\Livewire\App\Incidents\Incidents as IncidentsComponent;
use App\Models\Contact;
use App\Models\Incident;
use App\Models\User;
use App\Notifications\ContactResponseNotification;
use App\Notifications\IncidentResponseNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

it('requires permission to access contact management', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test(ContactsComponent::class)
        ->assertForbidden();
});

it('sends email response to a contact inquiry', function (): void {
    Notification::fake();

    $permission = Permission::findOrCreate('manage contacts');
    $user = User::factory()->create();
    $user->givePermissionTo($permission);

    $this->actingAs($user);

    $contact = Contact::create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '0801-234-5678',
        'message' => 'I would love to learn more about your services.',
    ]);

    $responseBody = 'Thank you for reaching out. Our team will contact you shortly.';

    Livewire::test(ContactsComponent::class)
        ->call('selectContact', $contact->id)
        ->set('responseMessage', $responseBody)
        ->call('sendResponse')
        ->assertHasNoErrors();

    Notification::assertSentOnDemand(ContactResponseNotification::class, function (ContactResponseNotification $notification, array $channels, object $notifiable) use ($contact, $responseBody): bool {
        return $notifiable->routes['mail'] === $contact->email
            && $notification->contact->is($contact)
            && $notification->responseMessage === $responseBody;
    });

    $contact->refresh();

    expect($contact->responded_at)->not->toBeNull();
    expect($contact->response_message)->toBe($responseBody);
    expect($contact->responder_id)->toBe($user->id);
});

it('requires permission to access incident management', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test(IncidentsComponent::class)
        ->assertForbidden();
});

it('sends email response to an incident reporter', function (): void {
    Notification::fake();

    $permission = Permission::findOrCreate('manage incidents');
    $user = User::factory()->create();
    $user->givePermissionTo($permission);

    $this->actingAs($user);

    $incident = Incident::create([
        'first_name' => 'John',
        'last_name' => 'Smith',
        'email' => 'john@example.com',
        'phone' => '0802-345-6789',
        'description' => 'An incident occurred near the central station.',
        'location' => 'Central Station',
        'happened_at' => now()->subDay(),
    ]);

    $responseBody = 'Thank you for the report. We are reviewing the details and will follow up.';

    Livewire::test(IncidentsComponent::class)
        ->call('selectIncident', $incident->id)
        ->set('responseMessage', $responseBody)
        ->call('sendResponse')
        ->assertHasNoErrors();

    Notification::assertSentOnDemand(IncidentResponseNotification::class, function (IncidentResponseNotification $notification, array $channels, object $notifiable) use ($incident, $responseBody): bool {
        return $notifiable->routes['mail'] === $incident->email
            && $notification->incident->is($incident)
            && $notification->responseMessage === $responseBody;
    });

    $incident->refresh();

    expect($incident->responded_at)->not->toBeNull();
    expect($incident->response_message)->toBe($responseBody);
    expect($incident->responder_id)->toBe($user->id);
});
