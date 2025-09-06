# Role-Specific Permissions

This application now supports role-specific permissions where the same permission can have different allowed models based on the user's role.

## How it Works

### Database Structure

- `permissions` table: Stores permission names (e.g., "create report")
- `roles` table: Stores role names (e.g., "police", "commissioner")  
- `permission_models` table: Links permissions to specific models for each role
  - `permission_id`: The permission
  - `role_id`: The role
  - `model`: The model class that this role can use with this permission

### Configuration (roles.json)

```json
{
    "name": "police",
    "permissions": [
        {
            "name": "create report",
            "models": [
                "App\\Models\\Profiles\\Commissioner",
                "App\\Models\\Profiles\\Acjmc"
            ]
        }
    ]
}
```

### Usage Examples

#### Using Gates

```php
// Check if a user can create a report for a specific model
Gate::allows('create-report-for', 'App\\Models\\Profiles\\Commissioner');

// Or for a specific user
Gate::forUser($user)->allows('create-report-for', 'App\\Models\\Profiles\\Commissioner');
```

#### Using Permission Helper Methods

```php
$permission = Permission::where('name', 'create report')->first();

// Check if a permission allows a model for a specific role
$permission->allowsModelForRole('App\\Models\\Profiles\\Commissioner', $roleId);

// Check if a permission allows a model for a specific user
$permission->allowsModelForUser('App\\Models\\Profiles\\Commissioner', $user);

// Get all models a role can use with this permission
$permission->getModelsForRole($roleId);
```

#### In Blade Templates

```blade
@can('create-report-for', 'App\\Models\\Profiles\\Commissioner')
    <a href="{{ route('reports.create', ['type' => 'commissioner']) }}">Create Commissioner Report</a>
@endcan
```

#### In Controllers

```php
public function createReport($type)
{
    $modelClass = 'App\\Models\\Profiles\\' . ucfirst($type);
    
    if (!Gate::allows('create-report-for', $modelClass)) {
        abort(403, 'You cannot create reports for this entity.');
    }
    
    // Continue with report creation...
}
```

## Current Role Permissions

### Police Role

- Can create reports for: Commissioner, Acjmc
- Cannot create reports for: AttorneyGeneral

### Commissioner Role  

- Can create reports for: AttorneyGeneral, Acjmc
- Cannot create reports for: Commissioner

## Adding New Role-Specific Permissions

1. Update `database/seeders/json/roles.json` with the new permission and models
2. Run `php artisan migrate:refresh --seed` to apply changes
3. Add Gate definitions in `AppServiceProvider` if needed
4. Use the new permissions in your application code
