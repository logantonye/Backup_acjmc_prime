<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use App\Models\Convict;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class CentralCriminalRecordRegistry extends Model
{
    use ProfileNameTrait, SharedRelations;

    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'location',
    ];

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function convicts()
    {
        return Convict::query()
            ->whereHas('reports', function ($query) {
                $query->where('recipient_id', $this->user->id);
            });
    }

    public function user()
    {
        return $this->morphOne(User::class, 'profileable');
    }
}
