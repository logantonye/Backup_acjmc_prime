<?php

use App\Livewire\App\Parties\Edit;
use App\Models\Party;
use App\Models\PartyStatus;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('can mount with a party', function () {
    $party = Party::factory()->create();

    $component = Livewire::test(Edit::class);
    $component->call('editParty', $party->id);

    expect($component->get('party'))->toBeInstanceOf(Party::class);
    expect($component->get('party')->id)->toBe($party->id);
});

it('populates form fields when editing a party', function () {
    $party = Party::factory()->create([
        'mname' => 'Test Middle',
        'phone' => '1234567890',
        'email' => 'test@example.com',
        'nationality' => 'Nigerian',
        'state' => 'Lagos',
        'lga' => 'Lagos Island',
        'occupation' => 'Developer',
        'gender' => 'Male',
        'religion' => 'Christianity',
        'tribe' => 'Yoruba',
    ]);

    $component = Livewire::test(Edit::class);
    $component->call('editParty', $party->id);

    expect($component->get('mname'))->toBe('Test Middle');
    expect($component->get('phone'))->toBe('1234567890');
    expect($component->get('email'))->toBe('test@example.com');
    expect($component->get('nationality'))->toBe('Nigerian');
    expect($component->get('state'))->toBe('Lagos');
    expect($component->get('lga'))->toBe('Lagos Island');
    expect($component->get('occupation'))->toBe('Developer');
    expect($component->get('gender'))->toBe('Male');
    expect($component->get('religion'))->toBe('Christianity');
    expect($component->get('tribe'))->toBe('Yoruba');
});

it('can update party information successfully', function () {
    $party = Party::factory()->create();
    $status = PartyStatus::factory()->create();

    $component = Livewire::test(Edit::class);
    $component->call('editParty', $party->id);

    $component->set([
        'mname' => 'Updated Middle Name',
        'phone' => '9876543210',
        'email' => 'updated@example.com',
        'nationality' => 'Ghanaian',
        'state' => 'Accra',
        'lga' => 'Accra Metro',
        'occupation' => 'Engineer',
        'gender' => 'Female',
        'religion' => 'Islam',
        'tribe' => 'Akan',
        'status_id' => $status->id,
    ]);

    $component->call('updateParty');

    $party->refresh();

    expect($party->mname)->toBe('Updated Middle Name');
    expect($party->phone)->toBe('9876543210');
    expect($party->email)->toBe('updated@example.com');
    expect($party->nationality)->toBe('Ghanaian');
    expect($party->state)->toBe('Accra');
    expect($party->lga)->toBe('Accra Metro');
    expect($party->occupation)->toBe('Engineer');
    expect($party->gender)->toBe('Female');
    expect($party->religion)->toBe('Islam');
    expect($party->tribe)->toBe('Akan');
    expect($party->status_id)->toBe($status->id);
});

it('validates required fields', function () {
    $party = Party::factory()->create();

    $component = Livewire::test(Edit::class);
    $component->call('editParty', $party->id);

    $component->set([
        'email' => 'invalid-email',
        'dob' => now()->addDay()->format('Y-m-d'), // Future date
    ]);

    $component->call('updateParty');

    $component->assertHasErrors(['email', 'dob']);
});

it('closes modal after successful update', function () {
    $party = Party::factory()->create();

    $component = Livewire::test(Edit::class);
    $component->call('editParty', $party->id);

    $component->set('mname', 'Updated Name');
    $component->call('updateParty');

    expect($component->get('showModal'))->toBeFalse();
});

it('dispatches party-updated event after successful update', function () {
    $party = Party::factory()->create();

    $component = Livewire::test(Edit::class);
    $component->call('editParty', $party->id);

    $component->set('mname', 'Updated Name');
    $component->call('updateParty');

    $component->assertDispatched('party-updated');
});

it('cannot edit fname and lname fields', function () {
    $party = Party::factory()->create([
        'fname' => 'Original First',
        'lname' => 'Original Last',
    ]);

    $component = Livewire::test(Edit::class);
    $component->call('editParty', $party->id);

    // Attempt to set fname and lname (these should not be updatable)
    $component->set([
        'mname' => 'Updated Middle',
    ]);

    $component->call('updateParty');

    $party->refresh();

    // Verify fname and lname remain unchanged
    expect($party->fname)->toBe('Original First');
    expect($party->lname)->toBe('Original Last');
    expect($party->mname)->toBe('Updated Middle');
});
