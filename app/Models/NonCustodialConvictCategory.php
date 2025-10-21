<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NonCustodialConvictCategory extends Model
{
    protected $fillable = [
        'id',
        'name',
    ];

    public function convicts()
    {
        return $this->hasMany(NonCustodialConvict::class, 'convict_category_id');
    }
}
