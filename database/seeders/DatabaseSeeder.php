<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Agency;
use App\Models\Offence;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\ReportType;
use Illuminate\Support\Str;
use App\Models\SuspectStatus;
use App\Models\ComplaintStatus;
use App\Models\HistoryCategory;
use App\Models\OffenceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $filesystem = new Filesystem();
        $agencies = collect(json_decode(file_get_contents(database_path('seeders/json/agencies.json')), associative: false))
            ->map(function ($agency) {
                $agency->model = Str::of($agency->name)->title()->replace(' ', '')->toString();
                return $agency;
            })->each(function ($agency) use ($filesystem) {
                Artisan::call("make:model {$agency->model} --force");
                // $path = app_path("Models/{$agency->model}.php");

                // $contents = $filesystem->get($path);
                // $contents = str_replace(
                //     'use Illuminate\\Database\\Eloquent\\Model;',
                //     "use Illuminate\\Foundation\\Auth\\User as Authenticatable;",
                //     $contents
                // );
                // $contents = str_replace('extends Model', 'extends Authenticatable', $contents);

                // $filesystem->put($path, $contents);
            });
        // file_put_contents(database_path('seeders/json/agency_data.json'), json_encode($agencies->toArray()));
        dd($agencies);

        if (Agency::count() == 0) {
            $agencies = collect(json_decode(file_get_contents(database_path('seeders/json/agencies.json')), associative: true))
                ->map(function ($agency) {
                    $agency = new Agency($agency);
                    $agency->save();
                    return $agency;
                });
        } else {
            $agencies = Agency::all();
        }
        dd($agencies);
        if (ReportType::count() === 0) {
            collect(json_decode(file_get_contents(database_path('seeders/json/report_types.json')), associative: true))
                ->each(function ($type) {
                    $report = new ReportType($type);
                    $report->save();
                });
        }
        if (SuspectStatus::count() === 0) {
            collect(json_decode(file_get_contents(database_path('seeders/json/suspect_statuses.json')), associative: true))
                ->each(function ($status) {
                    $status = new SuspectStatus($status);
                    $status->save();
                });
        }
        if (Offence::count() === 0) {
            collect(json_decode(file_get_contents(database_path('seeders/json/offences.json')), associative: true))
                ->each(function (array $offence) {
                    $offence = new Offence($offence);
                    $offence->save();
                });
        }
        if (ComplaintStatus::count() === 0) {
            collect(json_decode(file_get_contents(database_path('seeders/json/complaint_statuses.json')), associative: true))
                ->each(function (array $status) {
                    $status = new ComplaintStatus($status);
                    $status->save();
                });
        }
        if (OffenceCategory::count() === 0) {
            collect([
                'Simple Offence',
                'Misdemeanor',
                'Felony',
            ])->each(function ($category) {
                $category = new OffenceCategory([
                    'name' => $category,
                ]);
                $category->save();
            });
        }
        if (HistoryCategory::count() === 0) {
            collect([
                'Case Filing',
                'Case Transfer',
                'Case Closure',
            ])->each(function (string $category) {
                $category = new HistoryCategory([
                    'name' => $category,
                ]);
                $category->save();
            });
        }
        if (Agency::count() == 0) {
            $agencies = collect(json_decode(file_get_contents(database_path('seeders/json/agencies.json')), associative: true))
                ->map(function ($agency) {
                    $agency = new Agency($agency);
                    $agency->save();
                    return $agency;
                });
        } else {
            $agencies = Agency::all();
        }
        if (User::count() === 0) {
            $courts = collect(json_decode(file_get_contents(database_path('seeders/json/high_courts.json')), associative: true));
            $collection = collect(json_decode(file_get_contents(database_path('seeders/json/users.json')), associative: true));
            $collection->each(function (array $user) {
                $user = new User($user);
                $user->password = Hash::make('1');
                $user->email_verified_at = now();
                $user->save();
            });
            $courts->each(function ($court) {
                $user = new User($court);
                $user->password = Hash::make('1');
                $user->email_verified_at = now();
                $user->save();
            });
        }
    }
}
