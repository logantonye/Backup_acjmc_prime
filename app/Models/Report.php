<?php

namespace App\Models;

use App\Observers\ReportObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

#[ObservedBy(ReportObserver::class)]
class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'reportable_id',
        'reportable_type',
        'report_type_id',
        'recipient_id',
        'title',
        'description',
        'started_at',
        'ended_at',
        'status',
        'officer',
    ];

    protected function casts()
    {
        return [
            'started_at' => 'datetime',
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

    public function convicts()
    {
        return $this->belongsToMany(Convict::class);
    }

    public function nonCustodialConvicts()
    {
        return $this->belongsToMany(NonCustodialConvict::class, 'non_custodial_convict_report', 'report_id', 'non_custodial_convict_id');
    }

    public function inmates()
    {
        return $this->belongsToMany(Inmate::class);
    }

    public function type()
    {
        return $this->belongsTo(ReportType::class, 'report_type_id');
    }

    public function files()
    {
        return $this->morphMany(File::class, 'file');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function sent($query)
    {
        return $query->where('reportable_id', Auth::user()->profile->id);
    }

    public function received($query)
    {
        return $query->whereNot('reportable_id', Auth::user()->profile->id);
    }
}
