<?php

namespace Database\Seeders;

use App\Models\ComplaintStatus;
use App\Models\HistoryCategory;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Offence;
use App\Models\OffenceCategory;
use App\Models\Permission;
use App\Models\Profiles\Commissioner;
use App\Models\Profiles\MagistrateCourt;
use App\Models\Profiles\MagistrateCourtDivision;
use App\Models\Profiles\Police;
use App\Models\ReportType;
use App\Models\SuspectStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting database seeder...');
        $this->command->newLine(1);
        if (SuspectStatus::count() === 0) {
            $this->command->info('🌱 Seeding suspect statuses....');
            $this->command->withProgressBar(
                totalSteps: json_decode(file_get_contents(database_path('seeders/json/suspect_statuses.json')), associative: true),
                callback: function ($status) {
                    $status = new SuspectStatus($status);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (Offence::count() === 0) {
            $this->command->info('🌱 Seeding offences....');
            $this->command->withProgressBar(
                totalSteps: json_decode(file_get_contents(database_path('seeders/json/offences.json')), associative: true),
                callback: function (array $offence) {
                    $offence = new Offence($offence);
                    $offence->save();
                }
            );
            $this->command->newLine();
        }
        if (ComplaintStatus::count() === 0) {
            $this->command->info('Setting complaint statuses....');
            $this->command->withProgressBar(
                totalSteps: json_decode(file_get_contents(database_path('seeders/json/complaint_statuses.json')), associative: true),
                callback: function (array $status) {
                    $status = new ComplaintStatus($status);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (OffenceCategory::count() === 0) {
            $this->command->info('🌱 Seeding offence categories....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Simple Offence',
                    'Misdemeanor',
                    'Felony',
                ],
                callback: function ($category) {
                    $category = new OffenceCategory([
                        'name' => $category,
                    ]);
                    $category->save();
                }
            );
            $this->command->newLine();
        }
        if (HistoryCategory::count() === 0) {
            $this->command->info('Setting history categories....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Complaint Management',
                    'Case Management',
                    'User Management',
                    'Report Management',
                    'Notification',
                ],
                callback: function (string $category) {
                    $category = new HistoryCategory([
                        'name' => $category,
                    ]);
                    $category->save();
                }
            );
            $this->command->newLine();
        }
        if (Role::count() == 0 && Permission::count() == 0) {
            $this->command->info('🌱 Seeding roles and permissions....');
            $this->command->withProgressBar(
                json_decode(file_get_contents(database_path('seeders/json/roles.json')), associative: true),
                function ($roleData) {
                    $role = Role::firstOrCreate(['name' => $roleData['name']]);
                    $permissions = collect($roleData['permissions'])->map(function ($permissionData) use ($role) {
                        $permission = Permission::firstOrCreate(['name' => $permissionData['name']]);
                        if (! empty($permissionData['models'])) {
                            foreach ($permissionData['models'] as $modelClass) {
                                $permission->models()->firstOrCreate([
                                    'role_id' => $role->id,
                                    'model' => $modelClass,
                                ]);
                            }
                        }

                        return $permission;
                    });
                    $role->syncPermissions($permissions->pluck('name')->toArray());
                }
            );
            $this->command->newLine();
        }
        if (ReportType::count() === 0) {
            $this->command->info('🌱 Seeding report types....');
            $this->command->withProgressBar(
                totalSteps: json_decode(file_get_contents(database_path('seeders/json/report_types.json')), associative: true),
                callback: function (array $type) {
                    $type = new ReportType($type);
                    $type->save();
                }
            );
            $this->command->newLine();
        }
        $this->command->newLine();
        if (User::count() === 0) {
            $this->command->info('🌱 Starting users seeder and roles assigning... Hold on this might take a while...');
            $this->command->newLine(1);
            // $courts = collect(json_decode(file_get_contents(database_path('seeders/json/high_courts.json')), associative: true));
            $collection = collect(json_decode(file_get_contents(database_path('seeders/json/users.json')), associative: true));
            $this->command->info('🌱 Seeding police ...');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] === 'police')->toArray(),
                callback: function (array $user) {
                    $profile = new Police([
                        'fname' => $user['fname'],
                        'lname' => $user['lname'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => Police::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding commissioner ...');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'commissioner')->toArray(),
                callback: function (array $user) {
                    $profile = new Commissioner([
                        'fname' => $user['fname'],
                        'lname' => $user['lname'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => Commissioner::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $magistrates = collect(json_decode(file_get_contents(database_path('seeders/json/magisterial_districts.json')), associative: true));
            $this->command->info('🌱 Seeding magisterial districts....');
            $this->command->withProgressBar(
                totalSteps: $magistrates->filter(fn ($district) => $district['role'] == 'magistrate-court'),
                callback: function (array $district) {
                    $profile = new MagistrateCourt([
                        'name' => $district['name'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $district['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => MagistrateCourt::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($district['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding magisterial family districts....');
            $this->command->withProgressBar(
                totalSteps: $magistrates->filter(fn ($district) => $district['role'] == 'magistrate-court-division'),
                callback: function (array $district) {
                    $profile = new MagistrateCourtDivision([
                        'name' => $district['name'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $district['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => MagistrateCourtDivision::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($district['role']);
                }
            );
            $this->command->newLine(2);
            $this->command->info('✅ Seeder ran successfully, Congratulations the application is ready!');
        }
    }
}
