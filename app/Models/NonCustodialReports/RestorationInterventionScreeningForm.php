<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class RestorationInterventionScreeningForm extends Model
{
    protected $table = 'nc_screening_forms';

    protected $fillable = [
        'reportable_id',
        'reportable_type',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }
}
