<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $fillable = [
        'user_id',
        'history_type',
        'history_id',
        'description',
        'history_category_id'
    ];

    public function history()
    {
        return $this->morphTo(__FUNCTION__, 'history_type', 'history_id');
    }

    public function category()
    {
        return $this->belongsTo(HistoryCategory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
