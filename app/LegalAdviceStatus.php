<?php

namespace App;

enum LegalAdviceStatus: int
{
    case INDICTED = 1;

    case EXONERATED = 2;

    case CHARGED_FOR_LESSER_OFFENCE = 3;
}
