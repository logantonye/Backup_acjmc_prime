<?php

use App\Models\Suspect;
use App\Models\SuspectStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('suspect workflow logic works correctly', function () {
    // Create status
    $status = SuspectStatus::firstOrCreate(['name' => 'Free']);
    
    // Create suspects directly
    $suspect1 = Suspect::create([
        'profile_type' => 'App\Models\Police',
        'profile_id' => 1,
        'fname' => 'John',
        'lname' => 'Doe',
        'suspect_status_id' => $status->id,
        'phone' => '1234567890',
        'gender' => 'male',
        'nationality' => 'Nigerian',
    ]);
    
    $suspect2 = Suspect::create([
        'profile_type' => 'App\Models\Police',
        'profile_id' => 1,
        'fname' => 'Jane',
        'lname' => 'Smith',
        'suspect_status_id' => $status->id,
        'phone' => '0987654321',
        'gender' => 'female',
        'nationality' => 'Nigerian',
    ]);
    
    // Test basic model functionality
    expect(Suspect::count())->toBe(2);
    expect($suspect1->fname)->toBe('John');
    expect($suspect1->lname)->toBe('Doe');
    expect($suspect2->fname)->toBe('Jane');
    expect($suspect2->lname)->toBe('Smith');
    
    // Test search functionality
    $searchResults = Suspect::where('fname', 'like', '%John%')->get();
    expect($searchResults)->toHaveCount(1);
    expect($searchResults->first()->fname)->toBe('John');
    
    // Test status relationship
    expect($suspect1->status->name)->toBe('Free');
    expect($suspect2->status->name)->toBe('Free');
});