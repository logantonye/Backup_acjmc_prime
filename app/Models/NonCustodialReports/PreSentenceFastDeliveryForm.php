<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class PreSentenceFastDeliveryForm extends Model
{
    protected $table = 'nc_fast_delivery_forms';

    protected $fillable = [
        'reportable_id',
        'reportable_type',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }
}
