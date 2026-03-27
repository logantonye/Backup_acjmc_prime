<?php

namespace App\Enums;

enum CaseFileCategory: int
{
    case OldDppCases = 1;
    case RemandApplicationCases = 2;

    public function label(): string
    {
        return match ($this) {
            self::OldDppCases => 'Old DPP Cases',
            self::RemandApplicationCases => 'Remand Application Cases',
        };
    }
}
