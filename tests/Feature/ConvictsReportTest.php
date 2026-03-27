<?php

use App\Livewire\App\ConvictsReport;
use App\Models\Convict;
use App\Models\ConvictCategory;
use App\Models\Offence;
use App\Models\Profiles\MagistrateCourt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as XlsxReader;
use Spatie\Permission\Models\Permission;
use Symfony\Component\HttpFoundation\StreamedResponse;

uses(RefreshDatabase::class);

it('generates offence counts for convicts report', function () {
    Permission::firstOrCreate(['name' => 'generate convicts report']);

    $court = MagistrateCourt::create([
        'name' => 'Central Magistrate Court',
        'phone' => '08012345678',
        'id_number' => 'CMC-001',
        'location' => 'City Centre',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $court->id,
        'profileable_type' => MagistrateCourt::class,
    ]);

    $user->givePermissionTo('generate convicts report');

    $this->actingAs($user);

    $category = ConvictCategory::create(['name' => 'General']);

    $theft = Offence::create([
        'name' => 'Theft',
        'section' => 'Section 1',
    ]);

    $assault = Offence::create([
        'name' => 'Assault',
        'section' => 'Section 2',
    ]);

    $inRangeDate = Carbon::parse('2024-06-15');

    $firstConvict = Convict::create([
        'convictable_id' => $court->id,
        'convictable_type' => MagistrateCourt::class,
        'category_id' => $category->id,
        'fname' => 'John',
        'lname' => 'Doe',
        'convicted_at' => $inRangeDate,
    ]);

    $firstConvict->offences()->attach($theft->id);

    $secondConvict = Convict::create([
        'convictable_id' => $court->id,
        'convictable_type' => MagistrateCourt::class,
        'category_id' => $category->id,
        'fname' => 'Jane',
        'lname' => 'Smith',
        'convicted_at' => $inRangeDate->copy()->addMonth(),
    ]);

    $secondConvict->offences()->attach([$theft->id, $assault->id]);

    $outOfRangeConvict = Convict::create([
        'convictable_id' => $court->id,
        'convictable_type' => MagistrateCourt::class,
        'category_id' => $category->id,
        'fname' => 'Peter',
        'lname' => 'Miles',
        'convicted_at' => Carbon::parse('2023-05-10'),
    ]);

    $outOfRangeConvict->offences()->attach($assault->id);

    Livewire::test(ConvictsReport::class)
        ->set('startDate', '2024-01-01')
        ->set('endDate', '2024-12-31')
        ->call('generateReport')
        ->assertSet('reportData', [
            'Assault' => 1,
            'Theft' => 2,
        ])
        ->assertSet('chartData.labels', ['Assault', 'Theft'])
        ->assertSet('chartData.datasets.0.data', [1, 2]);
});

it('exports convicts report data to excel', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate convicts report']);
    $user->givePermissionTo('generate convicts report');

    $this->actingAs($user);

    $component = Livewire::test(ConvictsReport::class)
        ->set('startDate', '2024-01-01')
        ->set('endDate', '2024-01-31')
        ->set('offences', ['Assault', 'Theft'])
        ->set('reportData', [
            'Assault' => 3,
            'Theft' => 5,
        ]);

    $component->call('downloadExcel');
    $component->assertFileDownloaded('convicts-report-2024-01-01-2024-01-31.xlsx');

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
    expect($sheet->getCell('B1')->getValue())->toBe('Total');

    expect($sheet->getCell('A2')->getValue())->toBe('Assault');
    expect($sheet->getCell('B2')->getValue())->toBe(3);

    expect($sheet->getCell('A3')->getValue())->toBe('Theft');
    expect($sheet->getCell('B3')->getValue())->toBe(5);

    expect($sheet->getCell('A4')->getValue())->toBe('Total');
    expect($sheet->getCell('B4')->getValue())->toBe(8);
});
