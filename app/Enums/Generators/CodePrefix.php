<?php

namespace App\Enums\Generators;

enum CodePrefix: string
{
    case TOUR = 'TR';
    case ADMIN = 'AD';
    case CLIENT = 'CL';
    case AGENT = 'AG';
    case BOOKING = 'BK';
    case PAYMENT = 'PY';
    case INVOICE = 'IV';
    case REFUND = 'RF';
}
