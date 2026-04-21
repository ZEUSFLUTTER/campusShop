<?php

namespace App\Enums;

enum ReportStatus: string
{
    case OUVERT = 'ouvert';
    case TRAITE = 'traite';
    case IGNORE = 'ignore';
}
