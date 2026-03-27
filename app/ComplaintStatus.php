<?php

namespace App;

enum ComplaintStatus: int
{
    case UNDER_INVESTIGATION = 1;

    case CONCLUDED_INVESTIGATION = 2;

    case CHARGED_TO_COURT = 3;

    case CLOSED = 4;
}
