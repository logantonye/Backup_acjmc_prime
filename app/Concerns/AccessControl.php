<?php

namespace App\Concerns;

use App\Models\Report;
use App\Models\Suspect;
use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;

trait AccessControl
{
    private ?array $accessSuspectsQueryModels = null;

    private ?array $accessDivisionsQueryModels = null;

    private ?array $accessComplaintsQueryModels = null;

    private ?array $accessReportsQueryModels = null;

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

    public function getReportsQuery()
    {
        if (is_null($this->accessReportsQueryModels)) {
            $this->accessReportsQueryModels = Auth::user()->roles->first()?->permissions
                ->where('name', 'view reports')->first()
                ?->getModelsForRole(
                    Auth::user()->roles->first()->id
                );
        }
        if (empty($this->accessReportsQueryModels)) {
            return Auth::user()->profile->reports();
        }
        return Report::query()->whereIn('report_type', $this->accessReportsQueryModels);
    }
}
