<?php

namespace App\Enums;

enum ContactMethod: string
{
    case Form = 'form';
    case Whatsapp = 'whatsapp';

    public function label(): string
    {
        return match ($this) {
            self::Form => 'نموذج الموقع',
            self::Whatsapp => 'واتساب',
        };
    }
}
