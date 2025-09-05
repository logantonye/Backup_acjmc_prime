<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Offence;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\ReportType;
use App\Models\SuspectStatus;
use App\Models\ComplaintStatus;
use App\Models\HistoryCategory;
use App\Models\OffenceCategory;
use App\Models\Profiles\Police;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Profiles\Commissioner;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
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
        if (User::count() === 0) {
            // $courts = collect(json_decode(file_get_contents(database_path('seeders/json/high_courts.json')), associative: true));
            $collection = collect(json_decode(file_get_contents(database_path('seeders/json/users.json')), associative: true));
            $collection->filter(fn($user) => $user['role'] === 'police')->each(function (array $user) {
                $profile = new Police([
                    'fname' => $user['fname'],
                    'lname' => $user['lname'],
                    'phone' => $user['phone'],
                    'id_number' => $user['id_number'],
                    'location' => $user['location'],
                ]);
                $profile->save();
                $user = new User([
                    'email' => $user['email'],
                    'profileable_id' => $profile->id,
                    'profileable_type' => Police::class,
                    'status' => 'active',
                ]);
                $user->password = Hash::make('1');
                $user->email_verified_at = now();
                $user->save();
            });
            $collection->filter(fn($user) => $user['role'] == 'commissioner')->each(function (array $user) {
                $profile = new Commissioner([
                    'fname' => $user['fname'],
                    'lname' => $user['lname'],
                    'phone' => $user['phone'],
                    'id_number' => $user['id_number'],
                    'location' => $user['location'],
                ]);
                $profile->save();
                $user = new User([
                    'email' => $user['email'],
                    'profileable_id' => $profile->id,
                    'profileable_type' => Commissioner::class,
                    'status' => 'active',
                ]);
                $user->password = Hash::make('1');
                $user->email_verified_at = now();
                $user->save();
            });
        }
    }
}
