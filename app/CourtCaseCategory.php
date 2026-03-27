<?php

namespace App;

enum CourtCaseCategory: int
{
    case BAIL_APPLICATION = 1;

    case APPEAL = 2;

    case CRIMINAL_CASE = 3;
}
