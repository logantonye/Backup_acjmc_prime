<?php

namespace App\Concerns;

use App\Models\Complaint;
use App\Models\Suspect;
use Illuminate\Support\Facades\Auth;

trait AccessControl
{
    private ?array $accessSuspectsQueryModels = null;

    private ?array $accessDivisionsQueryModels = null;

    private ?array $accessComplaintsQueryModels = null;

    public function getSuspectsQuery()
    {
        if (is_null($this->accessSuspectsQueryModels)) {
            $this->accessSuspectsQueryModels = Auth::user()->roles->first()?->permissions
                ->where('name', 'view suspects')->first()
                ?->getModelsForRole(
                    Auth::user()->roles->first()->id
                );
        }
        if (empty($this->accessSuspectsQueryModels)) {
            return Auth::user()->profile->suspects();
        }
        return Suspect::query()->whereIn('profile_type', $this->accessSuspectsQueryModels);
    }

    public function getDivisionsQuery()
    {
        if (is_null($this->accessDivisionsQueryModels)) {
            $this->accessDivisionsQueryModels = Auth::user()->roles->first()?->permissions
                ->where('name', 'view divisions')->first()
                ?->getModelsForRole(
                    Auth::user()->roles->first()->id
                );
        }
        if (empty($this->accessDivisionsQueryModels)) {
            return Auth::user()->profile->divisions();
        }
        return $this->accessDivisionsQueryModels[0]::query();
    }

    public function getComplaintsQuery()
    {
        if (is_null($this->accessComplaintsQueryModels)) {
            $this->accessComplaintsQueryModels = Auth::user()->roles->first()?->permissions
                ->where('name', 'view complaints')->first()
                ?->getModelsForRole(
                    Auth::user()->roles->first()->id
                );
        }
        if (empty($this->accessComplaintsQueryModels)) {
            return Auth::user()->profile->complaints();
        }
        return Complaint::query()->whereIn('complaint_type', $this->accessComplaintsQueryModels);
    }
}
