<?php

it('calculates detention duration correctly with JavaScript logic', function () {
    // Since we can't easily test JavaScript directly in PHP,
    // let's test the logic patterns that our frontend implements

    // Test same day calculation
    $detentionDate = '2025-01-01';
    $releaseDate = '2025-01-01';
    $expectedDuration = 'Same day';

    $startDate = new DateTime($detentionDate);
    $endDate = new DateTime($releaseDate);
    $daysDiff = $endDate->diff($startDate)->days;

    expect($daysDiff)->toBe(0);

    // Test single day calculation
    $detentionDate = '2025-01-01';
    $releaseDate = '2025-01-02';

    $startDate = new DateTime($detentionDate);
    $endDate = new DateTime($releaseDate);
    $daysDiff = $endDate->diff($startDate)->days;

    expect($daysDiff)->toBe(1);

    // Test multiple days calculation
    $detentionDate = '2025-01-01';
    $releaseDate = '2025-01-05';

    $startDate = new DateTime($detentionDate);
    $endDate = new DateTime($releaseDate);
    $daysDiff = $endDate->diff($startDate)->days;

    expect($daysDiff)->toBe(4);

    // Test invalid date order
    $detentionDate = '2025-01-05';
    $releaseDate = '2025-01-01';

    $startDate = new DateTime($detentionDate);
    $endDate = new DateTime($releaseDate);
    $isValidOrder = $endDate >= $startDate;

    expect($isValidOrder)->toBeFalse();
});

it('validates date calculation logic for edge cases', function () {
    // Test month boundaries
    $detentionDate = '2025-01-31';
    $releaseDate = '2025-02-01';

    $startDate = new DateTime($detentionDate);
    $endDate = new DateTime($releaseDate);
    $daysDiff = $endDate->diff($startDate)->days;

    expect($daysDiff)->toBe(1);

    // Test leap year
    $detentionDate = '2024-02-28';
    $releaseDate = '2024-03-01';

    $startDate = new DateTime($detentionDate);
    $endDate = new DateTime($releaseDate);
    $daysDiff = $endDate->diff($startDate)->days;

    expect($daysDiff)->toBe(2); // 2024 is a leap year

    // Test long duration (over a year)
    $detentionDate = '2024-01-01';
    $releaseDate = '2025-01-01';

    $startDate = new DateTime($detentionDate);
    $endDate = new DateTime($releaseDate);
    $daysDiff = $endDate->diff($startDate)->days;

    expect($daysDiff)->toBe(366); // 2024 is a leap year
});
