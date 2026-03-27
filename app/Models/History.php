<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $fillable = [
        'historyable_type',
        'historyable_id',
        'description',
        'history_category_id',
    ];

    public function historyable()
    {
        return $this->morphTo(__FUNCTION__, 'historyable_type', 'historyable_id');
    }

    public function category()
    {
        return $this->belongsTo(HistoryCategory::class, 'history_category_id');
    }
}
