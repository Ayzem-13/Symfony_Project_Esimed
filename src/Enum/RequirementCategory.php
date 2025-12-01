<?php

namespace App\Enum;

enum RequirementCategory: string
{
    case DATA = 'data';
    case PERFORMANCE = 'performance';
    case USER_INTERFACE = 'user_interface';
    case QUALITY = 'quality';
    case SERVICES = 'services';
}
