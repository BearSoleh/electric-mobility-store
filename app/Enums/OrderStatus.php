<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PendingPayment = 'pending_payment';
    case Confirmed = 'confirmed';
    case Processing = 'processing';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function allowedNext(): array
    {
        return match ($this) {
            self::PendingPayment => [self::Confirmed, self::Cancelled], self::Confirmed => [self::Processing, self::Cancelled], self::Processing => [self::Completed], default => []
        };
    }

    public function label(): string
    {
        return ucfirst(str_replace('_', ' ', $this->value));
    }
}
