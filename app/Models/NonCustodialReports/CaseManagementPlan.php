<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class CaseManagementPlan extends Model
{
    protected $fillable = [
        'reportable_id',
        'reportable_type',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }
}
