<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class NonCustodialSentenceProgressReport extends Model
{
    protected $table = 'nc_progress_reports';

    protected $fillable = [
        'reportable_id',
        'reportable_type',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }
}
