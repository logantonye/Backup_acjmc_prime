# Returns Report - Visual Flow

## User Journey

```
┌─────────────────────────────────────────────────────────────────┐
│                        RETURNS PAGE                             │
│  ┌────────────────────────────────────────────────────────┐    │
│  │  Search: [________________]  [Create] [Generate Report]│    │
│  └────────────────────────────────────────────────────────┘    │
│                                                                  │
│  Sent Returns Table                                             │
│  ┌─────┬──────────┬────────┬────────┬────────┬──────────┐     │
│  │ S/N │ Type     │ Period │ Status │ Cases  │ Actions  │     │
│  ├─────┼──────────┼────────┼────────┼────────┼──────────┤     │
│  │  1  │ Monthly  │ Jan... │ Viewed │   15   │  [View]  │     │
│  └─────┴──────────┴────────┴────────┴────────┴──────────┘     │
└─────────────────────────────────────────────────────────────────┘
                              │
                              │ Click "Generate Report"
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│                    REPORT GENERATION PAGE                       │
│                                                                  │
│  ┌────────────────────────────────────────────────────────┐    │
│  │  Generate Report on Returns                            │    │
│  │                                                         │    │
│  │  Start Date: [2024-01-01▼]  End Date: [2024-12-31▼]   │    │
│  │                                                         │    │
│  │  Profile Model: [Police Station A          ▼]         │    │
│  │                                                         │    │
│  │                    [Generate Report Button]            │    │
│  └────────────────────────────────────────────────────────┘    │
│                                                                  │
│              ▼ After clicking "Generate Report"                 │
│                                                                  │
│  ┌────────────────────────────────────────────────────────┐    │
│  │  Report Results                                        │    │
│  │                                                         │    │
│  │  CROSS-TABULATION TABLE                                │    │
│  │  ┌────────────┬──────────┬──────────┬──────────┬─────┐│    │
│  │  │ Offence    │ John Doe │Jane Smith│Bob Jones │Total││    │
│  │  ├────────────┼──────────┼──────────┼──────────┼─────┤│    │
│  │  │ Theft      │    5     │    3     │    2     │ 10  ││    │
│  │  │ Assault    │    2     │    7     │    1     │ 10  ││    │
│  │  │ Burglary   │    0     │    4     │    6     │ 10  ││    │
│  │  ├────────────┼──────────┼──────────┼──────────┼─────┤│    │
│  │  │ Total      │    7     │   14     │    9     │ 30  ││    │
│  │  └────────────┴──────────┴──────────┴──────────┴─────┘│    │
│  │                                                         │    │
│  │  VISUAL REPRESENTATION                                 │    │
│  │  ┌──────────────────────────────────────────────────┐ │    │
│  │  │     Offences by Profile - Bar Chart              │ │    │
│  │  │  10│                                              │ │    │
│  │  │   9│        ██                                    │ │    │
│  │  │   8│        ██                                    │ │    │
│  │  │   7│  ██    ██                                    │ │    │
│  │  │   6│  ██ ██ ██          ██                        │ │    │
│  │  │   5│  ██ ██ ██          ██                        │ │    │
│  │  │   4│  ██ ██ ██    ██    ██                        │ │    │
│  │  │   3│  ██ ██ ██    ██    ██                        │ │    │
│  │  │   2│  ██ ██ ██    ██ ██ ██                        │ │    │
│  │  │   1│  ██ ██ ██    ██ ██ ██                        │ │    │
│  │  │   0└──────────────────────────────────────────    │ │    │
│  │  │      Theft   Assault  Burglary                    │ │    │
│  │  │      ■ John Doe  ■ Jane Smith  ■ Bob Jones        │ │    │
│  │  └──────────────────────────────────────────────────┘ │    │
│  │                                                         │    │
│  │  [Print Report]                    [Back to Returns]   │    │
│  └────────────────────────────────────────────────────────┘    │
└─────────────────────────────────────────────────────────────────┘
```

## Color Coding in Table

```
┌─────────────────────────────────────────────┐
│  Count Range  │  Color  │  Meaning          │
├───────────────┼─────────┼───────────────────┤
│      0        │  Gray   │  No occurrences   │
│     1-5       │  Blue   │  Low frequency    │
│    6-10       │  Green  │  Moderate         │
│   11-20       │  Yellow │  High             │
│     21+       │  Red    │  Very high        │
└───────────────┴─────────┴───────────────────┘
```

## Data Relationships

```
┌──────────┐
│ Returns  │
└────┬─────┘
     │
     ├─────────┬─────────────────┬──────────────┐
     │         │                 │              │
     ▼         ▼                 ▼              ▼
┌─────────┐ ┌──────────┐  ┌────────────┐  ┌──────────┐
│ Cases   │ │CourtCases│  │ Returnable │  │Quarter   │
└────┬────┘ └────┬─────┘  └────────────┘  └──────────┘
     │           │
     │           │
     ▼           ▼
┌──────────────────────┐
│     Offences         │
│  - name              │
│  - section           │
└──────────────────────┘
```

## Report Generation Algorithm

```
START
│
├─ User enters:
│  ├─ Start Date
│  ├─ End Date
│  └─ Profile Model
│
├─ Validate inputs
│  ├─ Dates valid?
│  └─ Model selected?
│
├─ Fetch data:
│  ├─ Get all users of selected model
│  └─ Get returns in date range
│
├─ Process returns:
│  FOR each return:
│    ├─ Get returnable profile name
│    ├─ FOR each case:
│    │   └─ FOR each offence:
│    │       └─ increment count[offence][profile]
│    └─ FOR each court case:
│        └─ FOR each offence:
│            └─ increment count[offence][profile]
│
├─ Build outputs:
│  ├─ reportData (for table)
│  └─ chartData (for chart)
│
└─ Render results
   ├─ Cross-tabulation table
   └─ Bar chart
│
END
```

## File Structure

```
acjmc/
├── app/
│   ├── Livewire/
│   │   └── App/
│   │       └── ReturnsReport.php ←── Component logic
│   └── Models/
│       ├── Returns.php ←── Fixed relationships
│       ├── Cases.php ←── Fixed offences() relationship
│       └── CourtCase.php ←── Fixed offences() relationship
├── resources/
│   ├── js/
│   │   └── app.js ←── Chart.js setup
│   └── views/
│       └── livewire/
│           └── app/
│               ├── returns.blade.php ←── Updated button
│               └── returns-report.blade.php ←── Report UI
├── routes/
│   └── web.php ←── Added /returns/report route
└── docs/
    ├── RETURNS_REPORT.md ←── User guide
    └── RETURNS_REPORT_IMPLEMENTATION.md ←── Technical docs
```

## API Flow

```
Browser                 Livewire Component          Database
   │                           │                        │
   │  1. Load /returns/report  │                        │
   ├──────────────────────────→│                        │
   │                           │  2. Get models         │
   │                           ├───────────────────────→│
   │                           │←───────────────────────┤
   │  3. Show form             │                        │
   │←──────────────────────────┤                        │
   │                           │                        │
   │  4. Submit form           │                        │
   ├──────────────────────────→│                        │
   │                           │  5. Validate inputs    │
   │                           │                        │
   │                           │  6. Fetch returns      │
   │                           ├───────────────────────→│
   │                           │     with cases &       │
   │                           │     court cases &      │
   │                           │     offences           │
   │                           │←───────────────────────┤
   │                           │                        │
   │                           │  7. Process data       │
   │                           │     - Aggregate counts │
   │                           │     - Build table      │
   │                           │     - Prepare chart    │
   │                           │                        │
   │  8. Render report         │                        │
   │←──────────────────────────┤                        │
   │                           │                        │
   │  9. Initialize Chart.js   │                        │
   │  (Alpine.js x-init)       │                        │
   │                           │                        │
```

## Screen Mockup (Mobile vs Desktop)

```
┌─────────────────┐              ┌──────────────────────────────────┐
│  MOBILE VIEW    │              │       DESKTOP VIEW               │
│                 │              │                                  │
│ [≡] Returns     │              │ ┌────────────────────────────┐  │
│                 │              │ │ Generate Report on Returns │  │
│ Start Date:     │              │ │                            │  │
│ [2024-01-01▼]   │              │ │ [2024-01-01▼] [2024-12-31▼]│  │
│                 │              │ │ [Police Station    ▼]      │  │
│ End Date:       │              │ │        [Generate]          │  │
│ [2024-12-31▼]   │              │ └────────────────────────────┘  │
│                 │              │                                  │
│ Model:          │              │ ┌────────────────────────────┐  │
│ [Police ▼]      │              │ │         TABLE              │  │
│                 │              │ │ │Offence│John│Jane│Bob│   │  │
│ [Generate]      │              │ │ │Theft  │ 5  │ 3  │ 2 │   │  │
│                 │              │ └────────────────────────────┘  │
│ ─────────────── │              │                                  │
│ <Scroll Table>  │              │ ┌────────────────────────────┐  │
│                 │              │ │         CHART              │  │
│ ─────────────── │              │ │   ██ █ █                   │  │
│                 │              │ │   ██ █ █                   │  │
│ [📊]            │              │ └────────────────────────────┘  │
│                 │              │                                  │
│ [Print] [Back]  │              │ [Print Report] [Back to Returns] │
└─────────────────┘              └──────────────────────────────────┘
```

## Success Indicators

✅ Permission check passes
✅ Form validates correctly
✅ Data fetches without errors
✅ Offences aggregate properly
✅ Table displays with correct counts
✅ Chart renders with all profiles
✅ Colors apply correctly
✅ Totals calculate accurately
✅ Print function works
✅ Navigation functions properly
✅ Mobile responsive design
✅ No JavaScript errors

## Error Handling

```
┌──────────────────────────────────────────┐
│ Potential Errors & Handling              │
├──────────────────────────────────────────┤
│ 1. No permission                         │
│    → 403 Forbidden page                  │
│                                          │
│ 2. Invalid dates                         │
│    → Validation error message            │
│                                          │
│ 3. No profiles found                     │
│    → Error notification                  │
│    → "No profiles found for model"       │
│                                          │
│ 4. No returns in date range              │
│    → Warning notification                │
│    → "No returns found for criteria"     │
│                                          │
│ 5. Chart.js not loaded                   │
│    → Graceful degradation                │
│    → Table still displays                │
└──────────────────────────────────────────┘
```
