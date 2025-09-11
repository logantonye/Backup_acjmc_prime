<?php

namespace App;

enum InmateCategory: int
{
    case REMAND_APPLICATION = 1;

    case AWAITING_TRIAL = 2;

    case CONVICTED = 3;
}
