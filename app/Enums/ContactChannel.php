<?php

namespace App\Enums;

enum ContactChannel: string
{
    case Whatsapp = 'whatsapp';
    case WhatsappGroup = 'whatsapp_group';
    case Telegram = 'telegram';

    public function label(): string
    {
        return match ($this) {
            self::Whatsapp => 'واتساب',
            self::WhatsappGroup => 'مجموعة واتساب',
            self::Telegram => 'مجموعة تيليجرام',
        };
    }
}
