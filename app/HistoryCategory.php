<?php

namespace App;

enum HistoryCategory: int
{
    case COMPLAINT_MANAGEMENT = 1;
    case CASE_MANAGEMENT = 2;
    case USER_MANAGEMENT = 3;
    case REPORT_MANAGEMENT = 4;
    case NOTIFICATION = 5;
    case CASE_FILE_MANAGEMENT = 6;
    case PARTY_MANAGEMENT = 7;
    case CONVICT_MANAGEMENT = 8;
    case SUSPECT_MANAGEMENT = 9;
}
