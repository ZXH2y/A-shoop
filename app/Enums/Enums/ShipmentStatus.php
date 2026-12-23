<?php

namespace App\Enums\Enums;

enum ShipmentStatus: string
{
    case Dikemas = 'dikemas';
    case Dikirim = 'dikirim';
    case Diterima = 'Diterima';
}
