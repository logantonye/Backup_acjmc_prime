<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'reportable_id',
        'reportable_type',
        'report_type_id',
        'title',
        'description',
        'stated_at',
        'ended_at',
    ];

    protected function casts()
    {
        return [
            'stated_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function reportable()
    {
        return $this->morphTo();
    }

    public function suspects()
    {
        return $this->belongsToMany(Suspect::class);
    }

    public function type()
    {
        return $this->belongsTo(ReportType::class, 'report_type_id');
    }

    public function files()
    {
        return $this->morphMany(File::class, 'file');
    }

    public function recipients()
    {
        return $this->belongsToMany(User::class, 'report_user')
            ->withPivot('status');
    }
}
