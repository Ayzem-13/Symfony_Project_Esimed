<?php

namespace App\Enum;

enum RequirementType: string
{
    case FUNCTIONAL = 'functional';
    case NON_FUNCTIONAL = 'non_functional';
}
