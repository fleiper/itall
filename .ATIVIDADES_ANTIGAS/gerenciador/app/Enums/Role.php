<?php

namespace App\Enums;

enum Role: string
{
    case MANAGER = 'manager';
    case DESIGNER = 'designer';
    case DEVELOPER = 'developer';
}