<?php

namespace App\Enums;

enum PaymentStatusEnum: int
{
    case paid = 1;
    case unpaid = 0;


    public function label(): string
    {
        return match ($this) {
            self::paid => 'Paid',
            self::unpaid => 'Unpaid',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::paid => 'success',
            self::unpaid => 'danger',
        };
    }
}