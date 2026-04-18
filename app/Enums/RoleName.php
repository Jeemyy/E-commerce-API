<?php

namespace App\Enums;

enum RoleName: string
{
    case Admin    = 'admin';
    case Vendor   = 'vendor';
    case Customer = 'customer';
}
