# Returns Report Generation Feature

## Overview
This feature allows authorized users to generate comprehensive reports on returns data, showing the distribution of offences across different profiles within a specified date range.

## How It Works

### 1. Access
- Users with the `generate returns` permission can access this feature
- Navigate to Returns page and click "Generate Report" button
- Alternatively, access directly via `/returns/report` route

### 2. Report Parameters
Users must provide three inputs:
- **Start Date**: Beginning of the date range to analyze
- **End Date**: End of the date range to analyze  
- **Profile Model**: Select which type of profiles to analyze (e.g., Police, DPP, Courts)

### 3. Data Processing
The system:
1. Fetches all returns within the date range for the selected profile model
2. Extracts offences from both Cases and CourtCases attached to those returns
3. Groups offences by profile name
4. Counts occurrences of each offence per profile

### 4. Report Output

#### Cross-Tabulation Table
- **Vertical Axis**: Offence names
- **Horizontal Axis**: Profile names (full names of users)
- **Cells**: Count of each offence attributed to each profile
- **Color Coding**:
  - Gray: 0 occurrences
  - Blue: 1-5 occurrences
  - Green: 6-10 occurrences
  - Yellow: 11-20 occurrences
  - Red: 21+ occurrences

#### Bar Chart
- Visual representation of the table data
- Each profile has a unique color
- X-axis: Offence names
- Y-axis: Count
- Grouped bar chart showing comparisons across profiles

### 5. Actions
- **Print Report**: Browser print dialog for hard copy
- **Back to Returns**: Navigate back to the returns list page

## Technical Implementation

### Files
- **Component**: `app/Livewire/App/ReturnsReport.php`
- **View**: `resources/views/livewire/app/returns-report.blade.php`
- **Route**: `routes/web.php` - `/returns/report`

### Models Used
- `Returns` - Main returns data
- `Cases` - Magistrate cases attached to returns
- `CourtCase` - Court cases attached to returns
- `Offence` - Offences attached to cases/court cases
- `User` - Profile owners

### Key Relationships
```
Returns
  └─ returnable (morphTo) → Profile
  ├─ cases (belongsToMany)
  │   └─ offences (belongsToMany)
  └─ courtCases (belongsToMany)
      └─ offences (belongsToMany)
```

### Permission Required
- `generate returns`

## Usage Example

1. User clicks "Generate Report" on Returns page
2. Selects date range: Jan 1, 2024 - Dec 31, 2024
3. Selects profile model: `App\Models\Profiles\Police`
4. Clicks "Generate Report"
5. System displays:
   - Table showing which officers recorded which offences and how many times
   - Bar chart visualizing the distribution
6. User can print or go back to returns list

## Chart.js Integration
- Chart.js v4.5.1 is used for visualization
- Imported via Vite in `resources/js/app.js`
- Available globally as `window.Chart`
- Bar chart type with customizable colors per profile
