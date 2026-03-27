<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use App\Models\Inmate;
use App\Models\PodReport;
use Illuminate\Database\Eloquent\Model;

class PlaceOfDetention extends Model
{
    use ProfileNameTrait, SharedRelations;

    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'location',
    ];

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }

    public function inmates()
    {
        return $this->morphMany(Inmate::class, 'inmateable');
    }

    public function podReports()
    {
        return $this->morphMany(PodReport::class, 'reportable');
    }
}
