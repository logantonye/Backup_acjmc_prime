<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class FinalWarningOfBreachProceeding extends Model
{
    protected $table = 'nc_final_warnings';

    protected $fillable = [
        'reportable_id',
        'reportable_type',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }
}
