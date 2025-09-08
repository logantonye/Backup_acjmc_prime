<?php

namespace App;

enum CaseCategory: int
{
    case OLD_DPP_CASE = 1;

    case REMAND_APPLICATION = 2;

    case CONTINUED_DETENTION = 3;

    case PRIVATE_COMPLAINTS = 4;

    case CRIMINAL_CASE = 5;
}
