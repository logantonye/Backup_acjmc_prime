<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NonCustodialConvictType extends Model
{
    protected $fillable = [
        'name',
    ];

    public function convicts()
    {
        return $this->hasMany(NonCustodialConvict::class, 'convict_type_id');
    }
}
