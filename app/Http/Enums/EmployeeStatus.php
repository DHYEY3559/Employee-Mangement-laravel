<?php

namespace App\Http\Enums;

enum EmployeeStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case ON_LEAVE = 'on_leave';
    case TERMINATED = 'terminated';
    case PROBATION = 'probation';

    public function label(): string
    {
        return match($this) {
            EmployeeStatus::ACTIVE => 'Active',
            EmployeeStatus::INACTIVE => 'Inactive',
            EmployeeStatus::ON_LEAVE => 'On Leave',
            EmployeeStatus::TERMINATED => 'Terminated',
            EmployeeStatus::PROBATION => 'Probation',
        };
    }
}
