<?php

namespace App;

enum SuspectStatus: int
{
    case FREE = 1;
    case IN_DETENTION = 2;
    case TRANSFERRED_TO_OTHER_DIVISION = 3;
    case CHARGED_TO_COURT = 4;
    case RELEASED_ON_BAIL = 5;
    case ARREST_HAS_BEEN_MADE = 6;
}
