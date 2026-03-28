<?php

use App\Enums\CaseFileCategory;
use App\Livewire\App\LegalAdvices\Detail;
use App\Models\LegalAdvice;
use App\Models\LegalAdviceStatus;
use App\Models\Profiles\ChiefRegistrar;
use App\Models\Profiles\Dpp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Event::fake();
    Notification::fake();
    Artisan::call('db:seed', ['--class' => 'PermissionsSeeder']);

    $this->dppProfile = Dpp::create([
        'name' => 'DPP Officer',
        'phone' => '123456789',
        'id_number' => 'DPP001',
        'location' => 'Location',
    ]);
    $this->dppUser = User::factory()->create([
        'profileable_id' => $this->dppProfile->id,
        'profileable_type' => Dpp::class,
    ]);
    $this->dppUser->assignRole('dpp');

    $this->crProfile = ChiefRegistrar::create([
        'name' => 'CR officer',
        'phone' => '987654321',
        'id_number' => 'CR001',
        'location' => 'Location',
    ]);
    $this->crUser = User::factory()->create([
        'profileable_id' => $this->crProfile->id,
        'profileable_type' => ChiefRegistrar::class,
    ]);
    $this->crUser->assignRole('chief-registrar');

    $this->advice = LegalAdvice::create([
        'sendable_id' => $this->dppProfile->id,
        'sendable_type' => Dpp::class,
        'forwardable_id' => $this->crProfile->id,
        'forwardable_type' => ChiefRegistrar::class,
        'status_id' => null,
        'sent_at' => null,
        'ccr_number' => 'CCR123',
        'complainant' => 'Complainant',
        'remand_application_number' => 'RAN123',
        'category' => CaseFileCategory::OldDppCases,
        'magistrate_name' => 'Name',
        'court_name' => 'Name',
        'court_number' => 'Name',
        'magisterial_district' => 'Name',
        'offences' => 'Name',
        'section_of_law' => 'Name',
    ]);

    // Ensure status 1 (Indicted) exists
    LegalAdviceStatus::firstOrCreate(['id' => 1], ['name' => 'Indicted']);
    LegalAdviceStatus::firstOrCreate(['id' => 2], ['name' => 'Exonerated']);
});

it('allows multiple status updates before sending final', function () {
    Auth::login($this->dppUser);

    Livewire::test(Detail::class, ['id' => $this->advice->id])
        ->set('status', 2) // Exonerated
        ->call('send')
        ->assertStatus(200);

    $this->advice->refresh();
    expect($this->advice->status_id)->toBe(2);
    expect($this->advice->sent_at)->not->toBeNull();

    // Now try to update it again
    Livewire::test(Detail::class, ['id' => $this->advice->id])
        ->assertSee('Update Status') // Now it should be visible
        ->set('status', LegalAdviceStatus::firstOrCreate(['name' => 'Exonerated'])->id)
        ->call('send')
        ->assertHasNoErrors();

    // Verify status was updated
    expect($this->advice->fresh()->status_id)->toBe(LegalAdviceStatus::where('name', 'Exonerated')->first()->id);
});

it('shows Information Filed link and hides Update Status button when Indicted', function () {
    $indictedStatus = LegalAdviceStatus::firstOrCreate(['name' => 'Indicted']);

    // Set status to Indicted and provide filing details
    $this->actingAs($this->dppUser);

    Livewire::test(Detail::class, ['id' => $this->advice->id])
        ->set('status', $indictedStatus->id)
        ->set('date_filed', now()->toDateString())
        ->set('court_filed', 'Test Court')
        ->set('charge_number', 'CH-123')
        ->call('send')
        ->assertHasNoErrors()
        ->assertSee('Information Filed')
        ->assertSee('View Filed Information')
        ->assertDontSee('Update Status');
});
