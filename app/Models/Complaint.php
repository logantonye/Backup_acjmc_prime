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
        'complaint_status_id',
        'crime_number',
        'title',
        'location',
        'incident_at',
        'complaint_at',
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
            'incident_at' => 'date',
            'complaint_at' => 'date',
            'court_at' => 'date',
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
        return $this->morphTo(__METHOD__);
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
