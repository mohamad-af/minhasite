<?php

namespace App\Enums;

use App\Support\Site;

enum ApplicationPackage: string
{
    case Basic = 'basic';
    case Standard = 'standard';
    case Premium = 'premium';

    public function label(): string
    {
        return (string) (Site::package($this->value)['name'] ?? $this->value);
    }

    /**
     * @return array<string, mixed>
     */
    public function details(): array
    {
        return Site::package($this->value);
    }
}
