<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use App\Models\CaseFile;
use Illuminate\Database\Eloquent\Model;

class ChiefRegistrar extends Model
{
    use SharedRelations, ProfileNameTrait;

    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'location',
    ];

    public function caseFiles()
    {
        return $this->morphMany(CaseFile::class, 'forwardable');
    }

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }
}
