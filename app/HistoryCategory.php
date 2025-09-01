<?php

namespace App;

enum HistoryCategory: int
{
    case CASE_CREATED = 1;

    case CASE_TRANSFER = 2;

    case CASE_CLOSED = 3;
}
