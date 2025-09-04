<?php

namespace App\Models;

use App\Observers\ComplaintsObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(ComplaintsObserver::class)]
class Complaint extends Model
{
    protected $fillable = [
        'complaint_id',
        'complaint_type',
        'complaint_from_id',
        'complaint_from_type',
        'creator_id',
        'creator_type',
        'complaint_status_id',
        'crime_number',
        'title',
        'location',
        'incident_at',
        'complaint_at',
        'transferred_at',
        'description',
        'department',
        'court_at',
        'charge_number',
        'court_name',
        'court_location',
    ];

    protected function casts(): array
    {
        return [
            'incident_at' => 'datetime',
            'complaint_at' => 'datetime',
            'court_at' => 'datetime',
            'transferred_at' => 'datetime',
        ];
    }

    public function officers()
    {
        return $this->belongsToMany(Officer::class);
    }

    public function status()
    {
        return $this->belongsTo(ComplaintStatus::class, 'complaint_status_id');
    }

    public function offences()
    {
        return $this->belongsToMany(Offence::class);
    }

    public function owner()
    {
        return $this->morphTo(__FUNCTION__, 'complaint_type', 'complaint_id');
    }

    public function from()
    {
        return $this->morphTo(__FUNCTION__, 'complaint_from_type', 'complaint_from_id');
    }

    public function creator()
    {
        return $this->morphTo(__FUNCTION__, 'creator_type', 'creator_id');
    }

    public function suspects()
    {
        return $this->belongsToMany(Suspect::class);
    }

    public function victims()
    {
        return $this->belongsToMany(Victim::class);
    }

    public function witnesses()
    {
        return $this->belongsToMany(Witness::class);
    }

    public function files()
    {
        return $this->morphMany(File::class, 'file');
    }
}
