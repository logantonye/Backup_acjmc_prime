<?php

namespace App\Models;

use App\Observers\ReturnsObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(ReturnsObserver::class)]
class Returns extends Model
{
    protected $fillable = [
        'returnable_id',
        'returnable_type',
        'quarter_id',
        'title',
        'status',
        'recipient_id',
        'return_type_id',
        'started_at',
        'ended_at',
        'cases_forwarded',
        'cases_disposed',
        'bail_applications',
        'dpp_cases',
        'remand_applications',
        'private_complaints',
        'criminal_cases',
        'd_old_dpp_cases',
        'd_remand_applications',
        'd_private_complaints',
        'd_criminal_cases',
    ];

    protected function casts()
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function returnable()
    {
        return $this->morphTo();
    }

    public function quarter()
    {
        return $this->belongsTo(Quarter::class);
    }

    public function type()
    {
        return $this->belongsTo(ReturnType::class, 'return_type_id');
    }

    public function files()
    {
        return $this->morphMany(File::class, 'file');
    }

    public function cases()
    {
        return $this->belongsToMany(Cases::class, 'cases_returns', 'returns_id', 'cases_id');
    }

    public function courtCases()
    {
        return $this->belongsToMany(CourtCase::class, 'court_case_returns', 'returns_id', 'court_case_id');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }
}
