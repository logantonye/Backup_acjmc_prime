<?php

namespace App\Concerns;

use Illuminate\Support\Str;

trait ProfileNameTrait
{
    public function fullName()
    {
        return Str::of($this->name)->title();
    }
}
