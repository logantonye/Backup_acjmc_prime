<?php

namespace App;

enum NonCustodialConvictCategoryEnum: int
{
    case COMMUNITY_SERVICE = 1;

    case PAROLE = 2;

    case PROBATION = 3;

    case RESTORATIVE_JUSTICE = 4;
}
