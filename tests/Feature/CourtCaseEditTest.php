<?php

use App\Livewire\App\CourtCases\Edit;
use App\Models\BailStatus;
use App\Models\CaseStatus;
use App\Models\CourtCase;
use App\Models\CourtCaseCategory;
use App\Models\DetentionCenter;
use App\Models\Quarter;
use App\Models\User;
use Livewire\Livewire;

it('component renders without errors', function () {
    $this->actingAs(User::factory()->create());

    $component = Livewire::test(Edit::class);

    expect($component)->not->toBeNull();
    $component->assertStatus(200);
});

it('loads court case data correctly when editing', function () {
    $this->actingAs(User::factory()->create());

    // Create related models
    $quarter = Quarter::factory()->create();
    $bailStatus = BailStatus::factory()->create();
    $caseStatus = CaseStatus::factory()->create();
    $category = CourtCaseCategory::factory()->create();
    $detentionCenter = DetentionCenter::factory()->create();

    // Create a court case
    $courtCase = CourtCase::factory()->create([
        'judicial_division' => 'Test Division',
        'judge_name' => 'Test Judge',
        'court_name' => 'Test Court',
        'court_number' => 'C001',
        'charge_number' => 'CH001',
        'sections_of_law' => 'Section 123',
        'judgement_outcome' => 'Convicted',
        'quarter_id' => $quarter->id,
        'bail_status_id' => $bailStatus->id,
        'case_status_id' => $caseStatus->id,
        'court_case_category_id' => $category->id,
        'detention_center_id' => $detentionCenter->id,
        'evidence' => ['Evidence 1', 'Evidence 2'],
    ]);

    $component = Livewire::test(Edit::class);
    $component->dispatch('show-edit-court-case', id: $courtCase->id);

    $component
        ->assertSet('case.id', $courtCase->id)
        ->assertSet('judicial_division', 'Test Division')
        ->assertSet('judge_name', 'Test Judge')
        ->assertSet('court_name', 'Test Court')
        ->assertSet('court_number', 'C001')
        ->assertSet('charge_number', 'CH001')
        ->assertSet('sections_of_law', 'Section 123')
        ->assertSet('judgement_outcome', 'Convicted')
        ->assertSet('quarter_id', (string) $quarter->id)
        ->assertSet('bail_status_id', (string) $bailStatus->id)
        ->assertSet('case_status_id', (string) $caseStatus->id)
        ->assertSet('court_case_category_id', (string) $category->id)
        ->assertSet('detention_center_id', (string) $detentionCenter->id)
        ->assertSet('evidence', ['Evidence 1', 'Evidence 2']);
});

it('updates court case successfully with changes', function () {
    $this->actingAs(User::factory()->create());

    // Create related models
    $quarter = Quarter::factory()->create();
    $newQuarter = Quarter::factory()->create(['name' => 'New Quarter']);

    // Create a court case
    $courtCase = CourtCase::factory()->create([
        'judicial_division' => 'Old Division',
        'judge_name' => 'Old Judge',
        'court_name' => 'Old Court',
        'quarter_id' => $quarter->id,
        'evidence' => ['Old Evidence'],
    ]);

    $component = Livewire::test(Edit::class);
    $component->dispatch('show-edit-court-case', id: $courtCase->id);

    $component
        ->set('judicial_division', 'New Division')
        ->set('judge_name', 'New Judge')
        ->set('court_name', 'New Court')
        ->set('quarter_id', (string) $newQuarter->id)
        ->set('evidence', ['New Evidence 1', 'New Evidence 2'])
        ->call('updateCase');

    $courtCase->refresh();

    expect($courtCase->judicial_division)->toBe('New Division');
    expect($courtCase->judge_name)->toBe('New Judge');
    expect($courtCase->court_name)->toBe('New Court');
    expect($courtCase->quarter_id)->toBe($newQuarter->id);
    expect($courtCase->evidence)->toBe(['New Evidence 1', 'New Evidence 2']);
});

it('can add and remove evidence items', function () {
    $this->actingAs(User::factory()->create());

    $component = Livewire::test(Edit::class);

    // Initially no evidence
    expect($component->get('evidence'))->toBe([]);

    // Add evidence
    $component->call('addEvidence');
    expect($component->get('evidence'))->toBe(['']);

    // Add more evidence
    $component->call('addEvidence');
    expect($component->get('evidence'))->toBe(['', '']);

    // Set evidence values
    $component
        ->set('evidence.0', 'Evidence 1')
        ->set('evidence.1', 'Evidence 2');

    expect($component->get('evidence'))->toBe(['Evidence 1', 'Evidence 2']);

    // Remove first evidence
    $component->call('removeEvidence', 0);
    expect($component->get('evidence'))->toBe(['Evidence 2']);
});
