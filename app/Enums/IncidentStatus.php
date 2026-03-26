<?php

namespace App\Enums;

enum IncidentStatus: string
{
    case Open       = 'Open';
    case InProgress = 'In Progress';
    case Resolved   = 'Resolved';
    case Closed     = 'Closed';

    public function color(): string
    {
        return match($this) {
            self::Open       => 'danger',
            self::InProgress => 'warning',
            self::Resolved   => 'success',
            self::Closed     => 'secondary',
        };
    }

    public function label(): string
    {
        return $this->value;
    }
}
