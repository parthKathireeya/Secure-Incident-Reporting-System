<?php

namespace App\Enums;

enum IncidentPriority: string
{
    case Low      = 'Low';
    case Medium   = 'Medium';
    case High     = 'High';
    case Critical = 'Critical';

    public function color(): string
    {
        return match($this) {
            self::Low      => 'success',
            self::Medium   => 'warning',
            self::High     => 'danger',
            self::Critical => 'dark',
        };
    }
}
