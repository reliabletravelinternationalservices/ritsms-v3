<?php

declare(strict_types=1);

namespace App\Enums\Schedule;

enum Status: string
{
    case AVAILABLE = 'available';
    case FEW_SLOTs = 'few_slots';
    case FULLY_BOOKED = 'fully_booked';
}
