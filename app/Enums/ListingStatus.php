<?php

namespace App\Enums;

enum ListingStatus: string
{
    case EN_ATTENTE = 'en_attente';
    case PUBLIE = 'publie';
    case RESERVE = 'reserve';
    case VENDU = 'vendu';
    case REJETE = 'rejete';
    case ARCHIVE = 'archive';
}
