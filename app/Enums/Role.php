<?php

declare(strict_types=1);

namespace App\Enums;

enum Role: string
{
    case Proponent = 'proponent';
    case DivisionChief = 'division_chief';
    case SeniorOfficer = 'senior_officer';
    case ProjectManager = 'project_manager';
}
