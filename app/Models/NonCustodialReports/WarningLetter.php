<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class WarningLetter extends Model
{
    protected $table = 'nc_warning_letters';

    protected $fillable = [
        'reportable_id',
        'reportable_type',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }
}
