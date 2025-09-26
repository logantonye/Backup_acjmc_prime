<?php

namespace Database\Seeders;

use App\Models\BailStatus;
use App\Models\CaseCategory;
use App\Models\CaseStatus;
use App\Models\ComplaintStatus;
use App\Models\ConvictCategory;
use App\Models\ConvictStatus;
use App\Models\CourtCaseCategory;
use App\Models\DetentionCenter;
use App\Models\HistoryCategory;
use App\Models\InmateCategory;
use App\Models\InmateStatus;
use App\Models\LegalAdviceStatus;
use App\Models\NonCustodialConvictStatus;
use App\Models\Offence;
use App\Models\OffenceCategory;
use App\Models\PartyStatus;
use App\Models\Permission;
use App\Models\Profiles\Acjmc;
use App\Models\Profiles\AttorneyGeneral;
use App\Models\Profiles\CentralCriminalRecordRegistry;
use App\Models\Profiles\ChiefJudge;
use App\Models\Profiles\ChiefRegistrar;
use App\Models\Profiles\CivilDefence;
use App\Models\Profiles\Commissioner;
use App\Models\Profiles\Custodial;
use App\Models\Profiles\Dpp;
use App\Models\Profiles\Dss;
use App\Models\Profiles\Efcc;
use App\Models\Profiles\HighCourt;
use App\Models\Profiles\HighCourtDivision;
use App\Models\Profiles\MagistrateCourt;
use App\Models\Profiles\MagistrateCourtDivision;
use App\Models\Profiles\Naptip;
use App\Models\Profiles\Ndlea;
use App\Models\Profiles\NonCustodial;
use App\Models\Profiles\PlaceOfDetention;
use App\Models\Profiles\Police;
use App\Models\Profiles\TacticalDivision;
use App\Models\Quarter;
use App\Models\ReportType;
use App\Models\ReturnType;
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
                    'Case File Management',
                    'Party Management',
                    'Convict Management',
                    'Suspect Management',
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
        if (Quarter::count() === 0) {
            $this->command->info('🌱 Seeding quarters....');
            $this->command->withProgressBar(
                totalSteps: [
                    'First Quarter',
                    'Second Quarter',
                    'Third Quarter',
                    'Fourth Quarter',
                ],
                callback: function (string $quarter) {
                    $quarter = new Quarter(['name' => $quarter]);
                    $quarter->save();
                }
            );
            $this->command->newLine();
        }
        if (LegalAdviceStatus::count() === 0) {
            $this->command->info('🌱 Seeding legal advice statuses....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Indicted',
                    'Exonerated',
                    'Charge for Lesser Offence',
                ],
                callback: function (string $status) {
                    $status = new LegalAdviceStatus(['name' => $status]);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (DetentionCenter::count() === 0) {
            $this->command->info('🌱 Seeding detention centers....');
            $this->command->withProgressBar(
                totalSteps: json_decode(file_get_contents(database_path('seeders/json/detention_centers.json')), associative: true),
                callback: function (array $center) {
                    $center = new DetentionCenter($center);
                    $center->save();
                }
            );
            $this->command->newLine();
        }
        if (BailStatus::count() === 0) {
            $this->command->info('🌱 Seeding bail statuses....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Bail not Granted',
                    'Bail Granted not Perfected',
                    'Bail Granted and Perfected',
                ],
                callback: function (string $status) {
                    $status = new BailStatus(['name' => $status]);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (CaseCategory::count() === 0) {
            $this->command->info('🌱 Seeding case categories....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Old DPP Case',
                    'Remand Application',
                    'Continued Detention',
                    'Private Complaints',
                    'Criminal Case',
                ],
                callback: function (string $category) {
                    $category = new CaseCategory(['name' => $category]);
                    $category->save();
                }
            );
            $this->command->newLine();
        }
        if (CourtCaseCategory::count() === 0) {
            $this->command->info('🌱 Seeding court case categories....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Bail Application',
                    'Appeal',
                    'Criminal Case',
                ],
                callback: function (string $category) {
                    $category = new CourtCaseCategory(['name' => $category]);
                    $category->save();
                }
            );
            $this->command->newLine();
        }
        if (CaseStatus::count() === 0) {
            $this->command->info('🌱 Seeding case statuses....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Plea',
                    'Hearing',
                    'Defence',
                    'Preliminary Objections',
                    'No Case Submission',
                    'Motion',
                    'Addresses',
                    'Ruling',
                    'Judgement/Sentence',
                ],
                callback: function (string $status) {
                    $status = new CaseStatus(['name' => $status]);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (PartyStatus::count() === 0) {
            $this->command->info('🌱 Seeding party statuses....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Free',
                    'In Detention',
                    'Released on Bail',
                ],
                callback: function (string $status) {
                    $status = new PartyStatus(['name' => $status]);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (ConvictStatus::count() === 0) {
            $this->command->info('🌱 Seeding convict statuses....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Free',
                    'In Detention',
                    'Released on Bail',
                ],
                callback: function (string $status) {
                    $status = new ConvictStatus(['name' => $status]);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (ConvictCategory::count() === 0) {
            $this->command->info('🌱 Seeding convict categories....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Convict',
                    'Sex Offender',
                    'Juvenile',
                ],
                callback: function (string $status) {
                    $status = new ConvictCategory(['name' => $status]);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (InmateCategory::count() === 0) {
            $this->command->info('🌱 Seeding inmates categories....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Remand Application',
                    'Awaiting Trial',
                    'Convicted',
                ],
                callback: function (string $status) {
                    $status = new InmateCategory(['name' => $status]);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (InmateStatus::count() === 0) {
            $this->command->info('🌱 Seeding inmates statuses....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Released on Bail',
                    'Discharged and Acquitted',
                    'Sentence Term Completed',
                    'Convicted',
                    'Released on Goal Delivery',
                    'Released on Magistrate Decongestion Exercise',
                    'Death',
                    'State Pardon',
                    'Parole',
                    'Others',
                ],
                callback: function (string $status) {
                    $status = new InmateStatus(['name' => $status]);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (NonCustodialConvictStatus::count() === 0) {
            $this->command->info('🌱 Seeding non custodial convicts statuses....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Converted Sentence',
                    'Sentence Term Completed',
                    'Still Serving',
                    'Absconded',
                ],
                callback: function (string $status) {
                    $status = new NonCustodialConvictStatus(['name' => $status]);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (ReturnType::count() === 0) {
            $this->command->info('🌱 Seeding return types....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Quarterly Return',
                    'Monthly Return',
                ],
                callback: function (string $status) {
                    $status = new ReturnType(['name' => $status]);
                    $status->save();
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
        if (Role::count() == 0 && Permission::count() == 0) {
            $this->command->info('🌱 Seeding roles and permissions....');
            $this->command->withProgressBar(
                totalSteps: json_decode(file_get_contents(database_path('seeders/json/roles.json')), associative: true),
                callback: function ($roleData) {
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
        $this->command->newLine();
        if (User::count() === 0) {
            $this->command->info('🌱 Starting users seeder and roles assigning... Hold on this might take a while...');
            $this->command->newLine(1);
            $collection = collect(json_decode(file_get_contents(database_path('seeders/json/users.json')), associative: true));
            $this->command->info('🌱 Seeding police divisions...');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] === 'police')->toArray(),
                callback: function (array $user) {
                    $profile = new Police([
                        'name' => $user['name'],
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
            $this->command->info('🌱 Seeding tactical divisions...');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] === 'tactical-division')->toArray(),
                callback: function (array $user) {
                    $profile = new TacticalDivision([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => TacticalDivision::class,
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
                        'name' => $user['name'],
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
            $this->command->newLine();
            $courts = collect(json_decode(file_get_contents(database_path('seeders/json/high_courts.json')), associative: true));
            $this->command->info('🌱 Seeding high courts....');
            $this->command->withProgressBar(
                totalSteps: $courts->filter(fn ($court) => $court['role'] == 'high-court'),
                callback: function (array $court) {
                    $profile = new HighCourt([
                        'name' => $court['name'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $court['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => HighCourt::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($court['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding high courts divisions....');
            $this->command->withProgressBar(
                totalSteps: $courts->filter(fn ($court) => $court['role'] == 'high-court-division'),
                callback: function (array $court) {
                    $profile = new HighCourtDivision([
                        'name' => $court['name'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $court['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => HighCourtDivision::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($court['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding custodials....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'custodial'),
                callback: function ($user) {
                    $profile = new Custodial([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => Custodial::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding non custodials....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'non-custodial'),
                callback: function ($user) {
                    $profile = new NonCustodial([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => NonCustodial::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding ministry members....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'attorney-general'),
                callback: function ($user) {
                    $profile = new AttorneyGeneral([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => AttorneyGeneral::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding chief judge....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'chief-judge'),
                callback: function ($user) {
                    $profile = new ChiefJudge([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => ChiefJudge::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding chief registrar....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'chief-registrar'),
                callback: function ($user) {
                    $profile = new ChiefRegistrar([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => ChiefRegistrar::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding dpps....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'dpp'),
                callback: function ($user) {
                    $profile = new Dpp([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => Dpp::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding dss....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'dss'),
                callback: function ($user) {
                    $profile = new Dss([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => Dss::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding efcc....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'efcc'),
                callback: function ($user) {
                    $profile = new Efcc([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => Efcc::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding ndlea....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'ndlea'),
                callback: function ($user) {
                    $profile = new Ndlea([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => Ndlea::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding naptip....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'naptip'),
                callback: function ($user) {
                    $profile = new Naptip([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => Naptip::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding civil defence....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'civil-defence'),
                callback: function ($user) {
                    $profile = new CivilDefence([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => CivilDefence::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding pods....');
            $this->command->withProgressBar(
                totalSteps: json_decode(file_get_contents(database_path('seeders/json/pod.json')), associative: true),
                callback: function ($pod) {
                    $profile = new PlaceOfDetention([
                        'name' => $pod['name'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $pod['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => PlaceOfDetention::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($pod['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding central criminal record registry....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'ccrr'),
                callback: function ($user) {
                    $profile = new CentralCriminalRecordRegistry([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => CentralCriminalRecordRegistry::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();
            $this->command->info('🌱 Seeding admin....');
            $this->command->withProgressBar(
                totalSteps: $collection->filter(fn ($user) => $user['role'] == 'admin'),
                callback: function ($user) {
                    $profile = new Acjmc([
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'id_number' => $user['id_number'],
                        'location' => $user['location'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => Acjmc::class,
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            $this->command->newLine();

            // End of seeder run
            $this->command->newLine(2);
            $this->command->info('✅ Seeder ran successfully, Congratulations the application is ready!');
        }
    }
}
