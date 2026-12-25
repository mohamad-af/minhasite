<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SiteLogo extends Component
{
    public function __construct(
        public string $variant = 'default',
        public bool $showArabic = true,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.site-logo');
    }
}
