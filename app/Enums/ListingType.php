<?php

namespace App\Enums;

enum ListingType: string
{
    case VENTE = 'vente';
    case DON = 'don';
    case ECHANGE = 'echange';
}
