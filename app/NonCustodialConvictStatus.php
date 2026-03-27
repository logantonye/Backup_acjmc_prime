<?php

namespace App;

enum NonCustodialConvictStatus: int
{
    case CONVERTED_SENTENCE = 1;

    case SENTENCE_TERM_COMPLETED = 2;

    case STILL_SERVING = 3;

    case ABSCONDED = 4;
}
