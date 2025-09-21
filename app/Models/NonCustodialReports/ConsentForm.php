<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class ConsentForm extends Model
{
    protected $table = 'nc_consent_forms';

    protected $fillable = [
        'reportable_id',
        'reportable_type',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }
}
