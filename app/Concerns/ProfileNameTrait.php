<?php

namespace App\Concerns;

use Illuminate\Support\Str;

trait ProfileNameTrait
{
    public function fullName()
    {
        return collect([
            Str::of($this->fname)->title(),
            Str::of($this->lname)->title(),
        ])->implode(' ');
    }
}
