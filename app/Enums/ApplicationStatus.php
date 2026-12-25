<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::New => 'جديد',
            self::Contacted => 'تم التواصل',
            self::InProgress => 'قيد التجهيز',
            self::Completed => 'مكتمل',
            self::Cancelled => 'ملغي',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::New => 'badge-coral',
            self::Contacted => 'badge',
            self::InProgress => 'badge-ok',
            self::Completed => 'badge-ok',
            self::Cancelled => 'badge-off',
        };
    }
}
