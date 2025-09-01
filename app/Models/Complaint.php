<?php

namespace App\Models;

use App\Observers\ComplaintsObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(ComplaintsObserver::class)]
class Complaint extends Model
{
    protected $fillable = [
        'user_id',
        'complaint_status_id',
        'title',
        'alleged_offence',
        'location',
        'incident_at',
        'description',
    ];

    public function status()
    {
        return $this->belongsTo(ComplaintStatus::class, 'complaint_status_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
