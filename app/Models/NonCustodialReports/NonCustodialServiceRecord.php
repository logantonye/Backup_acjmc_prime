<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class NonCustodialServiceRecord extends Model
{
    protected $table = 'nc_service_records';

    protected $fillable = [
        'reportable_id',
        'reportable_type',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }
}
