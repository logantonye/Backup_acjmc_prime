<?php

use App\Livewire\App\InmatesReport;
use App\Models\Inmate;
use App\Models\InmateCategory;
use App\Models\InmateStatus;
use App\Models\Offence;
use App\Models\Profiles\Custodial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as XlsxReader;
use Spatie\Permission\Models\Permission;
use Symfony\Component\HttpFoundation\StreamedResponse;

uses(RefreshDatabase::class);

it('generates offence counts for inmates report', function () {
    Permission::firstOrCreate(['name' => 'create inmates report']);

    $custodial = Custodial::create([
        'name' => 'Central Facility',
        'phone' => '08098765432',
        'id_number' => 'CF-001',
        'location' => 'Capital City',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $custodial->id,
        'profileable_type' => Custodial::class,
    ]);

    $user->givePermissionTo('create inmates report');

    $this->actingAs($user);

    $category = InmateCategory::create(['name' => 'Remand']);
    $status = InmateStatus::create(['name' => 'Active']);

    $theft = Offence::create([
        'name' => 'Theft',
        'section' => 'Section 1',
    ]);

    $assault = Offence::create([
        'name' => 'Assault',
        'section' => 'Section 2',
    ]);

    $firstInmate = Inmate::create([
        'inmateable_id' => $custodial->id,
        'inmateable_type' => Custodial::class,
        'inmate_status_id' => $status->id,
        'inmate_category_id' => $category->id,
        'custody_number' => 'CUST-001',
        'name' => 'John Doe',
        'admitted_at' => Carbon::parse('2024-04-15'),
    ]);

    $firstInmate->offences()->attach($theft->id);

    $secondInmate = Inmate::create([
        'inmateable_id' => $custodial->id,
        'inmateable_type' => Custodial::class,
        'inmate_status_id' => $status->id,
        'inmate_category_id' => $category->id,
        'custody_number' => 'CUST-002',
        'name' => 'Jane Smith',
        'admitted_at' => Carbon::parse('2024-05-20'),
    ]);

    $secondInmate->offences()->attach([$theft->id, $assault->id]);

    $outOfRangeInmate = Inmate::create([
        'inmateable_id' => $custodial->id,
        'inmateable_type' => Custodial::class,
        'inmate_status_id' => $status->id,
        'inmate_category_id' => $category->id,
        'custody_number' => 'CUST-003',
        'name' => 'Peter Miles',
        'admitted_at' => Carbon::parse('2023-08-10'),
    ]);

    $outOfRangeInmate->offences()->attach($assault->id);

    Livewire::test(InmatesReport::class)
        ->set('startDate', '2024-01-01')
        ->set('endDate', '2024-12-31')
        ->call('generateReport')
        ->assertSet('reportData', [
            'Assault' => 1,
            'Theft' => 2,
        ])
        ->assertSet('chartData.labels', ['Assault', 'Theft'])
        ->assertSet('chartData.datasets.0.data', [1, 2])
        ->assertSet('totalInmates', 2);
});

it('exports inmates report data to excel', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'create inmates report']);
    $user->givePermissionTo('create inmates report');

    $this->actingAs($user);

    $component = Livewire::test(InmatesReport::class)
        ->set('startDate', '2024-01-01')
        ->set('endDate', '2024-01-31')
        ->set('offences', ['Assault', 'Theft'])
        ->set('reportData', [
            'Assault' => 3,
            'Theft' => 5,
        ])
        ->set('totalInmates', 4);

    $component->call('downloadExcel');
    $component->assertFileDownloaded('inmates-report-2024-01-01-2024-01-31.xlsx');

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

    expect($sheet->getCell('A5')->getValue())->toBe('Total Inmates');
    expect($sheet->getCell('B5')->getValue())->toBe(4);
});
