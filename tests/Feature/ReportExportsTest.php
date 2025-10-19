<?php

use App\Livewire\App\ReportsReport;
use App\Livewire\App\ReturnsReport;
use App\Models\Profiles\Police;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as XlsxReader;
use Spatie\Permission\Models\Permission;
use Symfony\Component\HttpFoundation\StreamedResponse;

uses(RefreshDatabase::class);

it('exports returns report data to excel', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate returns']);
    $user->givePermissionTo('generate returns');

    $this->actingAs($user);

    $component = Livewire::test(ReturnsReport::class)
        ->set('startDate', '2025-01-01')
        ->set('endDate', '2025-01-31')
        ->set('selectedModel', Police::class)
        ->set('profiles', ['Alpha Unit', 'Bravo Unit'])
        ->set('offences', ['Offence A', 'Offence B'])
        ->set('reportData', [
            'Offence A' => ['Alpha Unit' => 3, 'Bravo Unit' => 1],
            'Offence B' => ['Alpha Unit' => 0, 'Bravo Unit' => 2],
        ]);

    $component->call('downloadExcel');
    $component->assertFileDownloaded('returns-report-police-2025-01-01-2025-01-31.xlsx');

    $response = $component->instance()->downloadExcel();
    expect($response)->toBeInstanceOf(StreamedResponse::class);

    ob_start();
    $response->sendContent();
    $binary = ob_get_clean();

    $tempFile = tempnam(sys_get_temp_dir(), 'xlsx');
    file_put_contents($tempFile, $binary);

    $reader = new XlsxReader;
    $spreadsheet = $reader->load($tempFile);
    unlink($tempFile);

    $sheet = $spreadsheet->getActiveSheet();

    expect($sheet->getCell('A1')->getValue())->toBe('Offence');
    expect($sheet->getCell('B1')->getValue())->toBe('Alpha Unit');
    expect($sheet->getCell('C1')->getValue())->toBe('Bravo Unit');
    expect($sheet->getCell('D1')->getValue())->toBe('Total');

    expect($sheet->getCell('A2')->getValue())->toBe('Offence A');
    expect($sheet->getCell('B2')->getValue())->toBe(3);
    expect($sheet->getCell('C2')->getValue())->toBe(1);
    expect($sheet->getCell('D2')->getValue())->toBe(4);

    expect($sheet->getCell('A3')->getValue())->toBe('Offence B');
    expect($sheet->getCell('B3')->getValue())->toBe(0);
    expect($sheet->getCell('C3')->getValue())->toBe(2);
    expect($sheet->getCell('D3')->getValue())->toBe(2);

    expect($sheet->getCell('A4')->getValue())->toBe('Total');
    expect($sheet->getCell('B4')->getValue())->toBe(3);
    expect($sheet->getCell('C4')->getValue())->toBe(3);
    expect($sheet->getCell('D4')->getValue())->toBe(6);
});

it('exports reports report data to excel', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $this->actingAs($user);

    $component = Livewire::test(ReportsReport::class)
        ->set('startDate', '2025-02-01')
        ->set('endDate', '2025-02-15')
        ->set('selectedModel', Police::class)
        ->set('profiles', ['Delta Unit', 'Echo Unit'])
        ->set('offences', ['Offence C'])
        ->set('reportData', [
            'Offence C' => ['Delta Unit' => 5, 'Echo Unit' => 7],
        ]);

    $component->call('downloadExcel');
    $component->assertFileDownloaded('reports-report-police-2025-02-01-2025-02-15.xlsx');

    $response = $component->instance()->downloadExcel();
    expect($response)->toBeInstanceOf(StreamedResponse::class);

    ob_start();
    $response->sendContent();
    $binary = ob_get_clean();

    $tempFile = tempnam(sys_get_temp_dir(), 'xlsx');
    file_put_contents($tempFile, $binary);

    $reader = new XlsxReader;
    $spreadsheet = $reader->load($tempFile);
    unlink($tempFile);

    $sheet = $spreadsheet->getActiveSheet();

    expect($sheet->getCell('A1')->getValue())->toBe('Offence');
    expect($sheet->getCell('B1')->getValue())->toBe('Delta Unit');
    expect($sheet->getCell('C1')->getValue())->toBe('Echo Unit');
    expect($sheet->getCell('D1')->getValue())->toBe('Total');

    expect($sheet->getCell('A2')->getValue())->toBe('Offence C');
    expect($sheet->getCell('B2')->getValue())->toBe(5);
    expect($sheet->getCell('C2')->getValue())->toBe(7);
    expect($sheet->getCell('D2')->getValue())->toBe(12);

    expect($sheet->getCell('A3')->getValue())->toBe('Total');
    expect($sheet->getCell('B3')->getValue())->toBe(5);
    expect($sheet->getCell('C3')->getValue())->toBe(7);
    expect($sheet->getCell('D3')->getValue())->toBe(12);
});
