# ConvictLinker Component Usage

## Overview

The ConvictLinker component functions identically to the SuspectLinker component, providing a complete system for linking convicts to reports or other entities.

## Components Created

### 1. ConvictLinker Component

**Path:** `app/Livewire/Components/ConvictLinker.php`
**Purpose:** Main component for managing linked convicts

### 2. Convicts Selection Component

**Path:** `app/Livewire/App/Reports/Create/Convicts.php`
**Purpose:** Modal for selecting convicts from existing records

### 3. ConvictLinker View

**Path:** `resources/views/livewire/components/convict-linker.blade.php`
**Purpose:** UI for displaying and managing linked convicts

### 4. Convicts Selection View

**Path:** `resources/views/livewire/app/reports/create/convicts.blade.php`
**Purpose:** Modal interface for convict selection

## Usage Example

### In a Form Component (e.g., Report Creation)

```php
// In your report creation component
class Create extends Component
{
    public array $linkedConvicts = [];

    // Listen for convict updates
    #[On('convicts-updated')]
    public function updateConvicts($convicts)
    {
        $this->linkedConvicts = $convicts;
    }

    public function render()
    {
        return view('livewire.app.reports.create', [
            'convicts' => $this->linkedConvicts
        ]);
    }
}
```

### In the Blade Template

```blade
<div x-data="{ selectConvict: false, createConvict: false }">
    <!-- ConvictLinker Component -->
    <livewire:components.convict-linker :convicts="$convicts" />

    <!-- Selection Modal -->
    <div x-show="selectConvict" x-cloak>
        <livewire:app.reports.create.convicts />
    </div>

    <!-- Event Listeners -->
    <div x-on:show-select-convict.window="selectConvict = true"></div>
    <div x-on:show-create-convict.window="createConvict = true"></div>
</div>
```

## Features

### ConvictLinker Features

-   ✅ Display linked convicts with names and details
-   ✅ Show convict status and category information
-   ✅ Remove convicts from the linked list
-   ✅ Add button with dropdown for create/link options
-   ✅ Visual count of linked convicts
-   ✅ Responsive design

### Convicts Selection Features

-   ✅ Search convicts by name
-   ✅ Filter by status (With Status/Without Status)
-   ✅ Date range filtering
-   ✅ Select All/Unselect All functionality
-   ✅ Multiple selection with checkboxes
-   ✅ Real-time search with debouncing
-   ✅ Responsive grid layout
-   ✅ Status and category badges
-   ✅ Access control integration

## Events

### Dispatched Events

-   `convicts-updated` - When convicts list changes
-   `show-create-convict` - To open convict creation modal
-   `show-select-convict` - To open convict selection modal

### Listened Events

-   `convicts-updated` - Updates the linked convicts
-   `convict-created-broadcast` - Auto-adds newly created convicts

## Access Control

Both components integrate with the application's access control system:

-   Uses `getConvictsQuery()` for proper cross-division access
-   Respects user permissions for viewing convicts
-   Supports permission checks for creating convicts

## Styling

-   Consistent with application design system
-   Blue theme matching other components
-   Responsive grid layouts
-   Hover states and transitions
-   Loading states for async operations
