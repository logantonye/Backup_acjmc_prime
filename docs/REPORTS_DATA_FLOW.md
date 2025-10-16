# Reports Generation - Data Flow Diagram

## User Flow

```
┌─────────────────────────────────────────────────────────────┐
│  Reports List Page (/user/reports)                          │
│  ┌────────────────────────────────────┐                     │
│  │  [Generate Report] Button         │                     │
│  │  @can('generate reports')          │                     │
│  └────────────────────────────────────┘                     │
│                      │                                       │
│                      │ wire:navigate                         │
│                      ▼                                       │
└─────────────────────────────────────────────────────────────┘
                       │
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│  Reports Report Page (/user/reports/report)                 │
│  ┌────────────────────────────────────┐                     │
│  │  Generate Report on Reports        │                     │
│  │  ┌──────────────────────────────┐  │                     │
│  │  │  Start Date: [________]      │  │                     │
│  │  │  End Date:   [________]      │  │                     │
│  │  │  Model:      [▼ Select]      │  │                     │
│  │  │  [Generate Report] Button    │  │                     │
│  │  └──────────────────────────────┘  │                     │
│  └────────────────────────────────────┘                     │
│                      │                                       │
│                      │ wire:submit.prevent="generateReport" │
│                      ▼                                       │
└─────────────────────────────────────────────────────────────┘
```

## Backend Data Processing

```
┌─────────────────────────────────────────────────────────────┐
│  ReportsReport::generateReport()                             │
└─────────────────────────────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│  Step 1: Fetch Users                                         │
│  User::where('profileable_type', $selectedModel)            │
│       ->with('profile')                                      │
│       ->get()                                                │
│                                                              │
│  Result: Collection of users with their profiles            │
└─────────────────────────────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│  Step 2: Build Profile Map                                   │
│  foreach ($users as $user) {                                │
│      $profileMap[$user->profileable_id] = fullName          │
│  }                                                           │
│                                                              │
│  Result: [profile_id => 'Full Name', ...]                  │
└─────────────────────────────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│  Step 3: Fetch Reports                                       │
│  Report::where('reportable_type', $selectedModel)           │
│         ->whereBetween('created_at', [$start, $end])        │
│         ->with(['suspects.complaints.offences',             │
│                 'reportable'])                               │
│         ->get()                                              │
│                                                              │
│  Result: Collection of reports with nested relationships    │
└─────────────────────────────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│  Step 4: Navigate Relationships & Count Offences            │
│                                                              │
│  foreach ($reports as $report) {                            │
│      $reportableId = $report->reportable_id                 │
│      $profileName = $profileMap[$reportableId]              │
│                                                              │
│      foreach ($report->suspects as $suspect) {  ◄─ Level 1 │
│          foreach ($suspect->complaints as $complaint) {     │
│                                               ◄─ Level 2    │
│              foreach ($complaint->offences as $offence) {   │
│                                               ◄─ Level 3    │
│                  $count = $offenceCounts                    │
│                      [$offence->name]                       │
│                      [$profileName]++                       │
│              }                                               │
│          }                                                   │
│      }                                                       │
│  }                                                           │
│                                                              │
│  Result: [                                                  │
│      'Offence 1' => [                                       │
│          'Profile A' => 5,                                  │
│          'Profile B' => 3                                   │
│      ],                                                     │
│      'Offence 2' => [...]                                   │
│  ]                                                          │
└─────────────────────────────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│  Step 5: Prepare Display Data                               │
│  $this->offences = array_keys($offenceCounts)              │
│  $this->profiles = array_unique(array_values($profileMap)) │
│  $this->reportData = $offenceCounts                         │
└─────────────────────────────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│  Step 6: Prepare Chart Data                                 │
│  foreach ($profiles as $profile) {                          │
│      foreach ($offences as $offence) {                      │
│          $data[] = $reportData[$offence][$profile] ?? 0     │
│      }                                                       │
│      $datasets[] = [                                        │
│          'label' => $profile,                               │
│          'data' => $data,                                   │
│          'backgroundColor' => $color                        │
│      ]                                                      │
│  }                                                          │
│  $this->chartData = ['labels' => offences,                 │
│                      'datasets' => $datasets]               │
└─────────────────────────────────────────────────────────────┘
```

## Frontend Display

```
┌─────────────────────────────────────────────────────────────┐
│  Cross-Tabulation Table                                      │
│  ┌────────────┬──────────┬──────────┬──────────┬────────┐  │
│  │ Offence    │ Profile A│ Profile B│ Profile C│ Total  │  │
│  ├────────────┼──────────┼──────────┼──────────┼────────┤  │
│  │ Theft      │    5     │    3     │    2     │   10   │  │
│  │ Assault    │    2     │    7     │    1     │   10   │  │
│  │ Robbery    │    1     │    0     │    4     │    5   │  │
│  ├────────────┼──────────┼──────────┼──────────┼────────┤  │
│  │ Total      │    8     │   10     │    7     │   25   │  │
│  └────────────┴──────────┴──────────┴──────────┴────────┘  │
└─────────────────────────────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│  Bar Chart (Chart.js)                                        │
│                                                              │
│   10 ┤ ███                                                  │
│    9 ┤ ███ ███                                              │
│    8 ┤ ███ ███                                              │
│    7 ┤ ███ ███ ███                                          │
│    6 ┤ ███ ███ ███                                          │
│    5 ┤ ███ ███ ███ ███                                      │
│    4 ┤ ███ ███ ███ ███                                      │
│    3 ┤ ███ ███ ███ ███ ███                                  │
│    2 ┤ ███ ███ ███ ███ ███ ███                              │
│    1 ┤ ███ ███ ███ ███ ███ ███ ███                          │
│    0 ┴─────────────────────────────────                     │
│        Theft  Assault  Robbery                              │
│                                                              │
│   Legend: ███ Profile A  ███ Profile B  ███ Profile C      │
└─────────────────────────────────────────────────────────────┘
```

## Database Relationships

```
┌──────────┐
│  Report  │
└──────────┘
     │ reportable_type (polymorphic)
     │ reportable_id
     │
     │ belongsToMany
     ▼
┌──────────┐
│ Suspect  │  ◄─ Pivot table: report_suspect
└──────────┘
     │
     │ belongsToMany
     ▼
┌────────────┐
│ Complaint  │  ◄─ Pivot table: complaint_suspect
└────────────┘
     │
     │ belongsToMany
     ▼
┌──────────┐
│ Offence  │  ◄─ Pivot table: complaint_offence
└──────────┘
```

## Comparison: Returns vs Reports

### Returns Path
```
Returns
  └─> Cases ────┐
  └─> CourtCases┘
         └─> Offences
```

### Reports Path
```
Reports
  └─> Suspects
       └─> Complaints
            └─> Offences
```

## Color Coding Logic

```php
// Table cell colors based on count
if ($count === 0)           → Gray   (bg-gray-100)
if ($count > 0 && <= 5)     → Blue   (bg-blue-100)
if ($count > 5 && <= 10)    → Green  (bg-green-100)
if ($count > 10 && <= 20)   → Yellow (bg-yellow-100)
if ($count > 20)            → Red    (bg-red-100)
```

## Chart Colors (10 Profiles Max)

```
Profile 1  →  Blue    (rgba(59, 130, 246, 0.8))
Profile 2  →  Green   (rgba(16, 185, 129, 0.8))
Profile 3  →  Orange  (rgba(251, 146, 60, 0.8))
Profile 4  →  Yellow  (rgba(234, 179, 8, 0.8))
Profile 5  →  Indigo  (rgba(99, 102, 241, 0.8))
Profile 6  →  Purple  (rgba(168, 85, 247, 0.8))
Profile 7  →  Teal    (rgba(20, 184, 166, 0.8))
Profile 8  →  Red     (rgba(239, 68, 68, 0.8))
Profile 9  →  Pink    (rgba(236, 72, 153, 0.8))
Profile 10 →  Cyan    (rgba(6, 182, 212, 0.8))
```

Colors repeat if more than 10 profiles (index % 10)
