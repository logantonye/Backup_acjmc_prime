<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class CaseManagementPlan extends Model
{
    protected $table = 'nc_case_plans';

    protected $fillable = [
        'reportable_id',
        'reportable_type',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }
}
