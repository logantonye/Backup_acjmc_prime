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
use App\Models\NonCustodialConvictCategory;
use App\Models\NonCustodialConvictStatus;
use App\Models\NonCustodialConvictType;
use App\Models\Offence;
use App\Models\OffenceCategory;
use App\Models\PartyCategory;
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
use App\Models\Profiles\HighCourtFamilyCourt;
use App\Models\Profiles\MagistrateCourt;
use App\Models\Profiles\MagistrateFamilyCourt;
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
    public static array $rolesMap = [
        'police' => Police::class,
        'commissioner' => Commissioner::class,
        'ccrr' => CentralCriminalRecordRegistry::class,
        'dpp' => Dpp::class,
        'chief-registrar' => ChiefRegistrar::class,
        'non-custodial' => NonCustodial::class,
        'custodial' => Custodial::class,
        'attorney-general' => AttorneyGeneral::class,
        'admin' => Acjmc::class,
        'dss' => Dss::class,
        'ndlea' => Ndlea::class,
        'naptip' => Naptip::class,
        'civil-defence' => CivilDefence::class,
        'efcc' => Efcc::class,
        'chief-judge' => ChiefJudge::class,
        'tactical-division' => TacticalDivision::class,
        'high-court' => HighCourt::class,
        'high-court-division' => HighCourtFamilyCourt::class,
        'magistrate-court' => MagistrateCourt::class,
        'magistrate-court-division' => MagistrateFamilyCourt::class,
        'pod' => PlaceOfDetention::class,
    ];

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
<<<<<<< HEAD
                // totalSteps: json_decode(file_get_contents(database_path('seeders/json/offences.json')), associative: true),
                totalSteps: [],
=======
                totalSteps: json_decode(file_get_contents(database_path('seeders/json/offences.json')), associative: true),
>>>>>>> main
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
        if (PartyCategory::count() === 0) {
            $this->command->info('🌱 Seeding party categories....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Prosecutor',
                    'Defendant',
                    'Complainant',
                    'Nominal Complainant',
                ],
                callback: function ($category) {
                    $category = new PartyCategory([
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
                    'Bail Granted but not perfected',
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
                    'Mention',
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
        if (NonCustodialConvictCategory::count() === 0) {
            $this->command->info('🌱 Seeding non custodial convict categories....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Community Service',
                    'Parole',
                    'Probation',
                    'Restorative Justice',
                    'Juvenile',
                    'Adult',
                ],
                callback: function ($category) {
                    $category = new NonCustodialConvictCategory(['name' => $category]);
                    $category->save();
                }
            );
            $this->command->newLine();
        }
        if (InmateCategory::count() === 0) {
            $this->command->info('🌱 Seeding inmates categories....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Remand Application',
                    // 'Awaiting Trial',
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
                    'Released on Gaol Delivery',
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
                    'Defaulter',
                ],
                callback: function (string $status) {
                    $status = new NonCustodialConvictStatus(['name' => $status]);
                    $status->save();
                }
            );
            $this->command->newLine();
        }
        if (NonCustodialConvictType::count() === 0) {
            $this->command->info('🌱 Seeding non custodial convicts types....');
            $this->command->withProgressBar(
                totalSteps: [
                    'Community Service',
                    'Probation',
                    'Compensation',
                    'Damages',
                    'Rehabilitation',
                    'Confinement',
                ],
                callback: function (string $status) {
                    $status = new NonCustodialConvictType(['name' => $status]);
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
            $this->command->withProgressBar(
<<<<<<< HEAD
                totalSteps: collect(json_decode(file_get_contents(database_path('seeders/json/users.json')), associative: true))->filter(fn ($user) => $user['role'] == 'admin')->toArray(),
=======
                totalSteps: collect(json_decode(file_get_contents(database_path('seeders/json/users.json')), associative: true))
                // ->filter(fn ($user) => $user['role'] == 'admin')
                ->toArray(),
>>>>>>> main
                callback: function ($user) {
                    $profile = new static::$rolesMap[$user['role']]([
                        'name' => $user['name'],
                    ]);
                    $profile->save();
                    $model = new User([
                        'email' => $user['email'],
                        'profileable_id' => $profile->id,
                        'profileable_type' => static::$rolesMap[$user['role']],
                        'status' => 'active',
                    ]);
                    $model->password = Hash::make('1');
                    $model->email_verified_at = now();
                    $model->save();
                    $model->assignRole($user['role']);
                }
            );
            // End of seeder run
            $this->command->newLine(2);
            $this->command->info('✅ Seeder ran successfully, Congratulations the application is ready!');
        }
    }
}
