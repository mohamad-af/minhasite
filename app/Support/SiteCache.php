<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class SiteCache
{
    public const HOME = 'site.home';

    public const SITEMAP = 'site.sitemap';

    public static function flush(): void
    {
        Cache::forget(self::HOME);
        Cache::forget(self::SITEMAP);
    }
}
