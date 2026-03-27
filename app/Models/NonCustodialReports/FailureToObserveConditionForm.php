<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class FailureToObserveConditionForm extends Model
{
    protected $table = 'nc_condition_forms';

    protected $fillable = [
        'reportable_id',
        'reportable_type',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }
}
