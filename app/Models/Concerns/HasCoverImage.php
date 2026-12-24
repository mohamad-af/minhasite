<?php

namespace App\Models\Concerns;

trait HasCoverImage
{
    public function coverUrl(?int $width = null): string
    {
        $url = filled($this->image_url) ? (string) $this->image_url : $this->defaultCoverUrl();

        if ($width === null) {
            return $url;
        }

        return $this->withImageWidth($url, $width);
    }

    public function coverSrcset(): string
    {
        return collect([480, 800, 1200])
            ->map(fn (int $width) => $this->coverUrl($width).' '.$width.'w')
            ->implode(', ');
    }

    abstract protected function defaultCoverUrl(): string;

    private function withImageWidth(string $url, int $width): string
    {
        $parts = parse_url($url);

        if (! isset($parts['host']) || ! str_contains($parts['host'], 'unsplash.com')) {
            return $url;
        }

        parse_str($parts['query'] ?? '', $query);
        $query['auto'] = $query['auto'] ?? 'format';
        $query['fit'] = $query['fit'] ?? 'crop';
        $query['w'] = (string) $width;
        $query['q'] = $query['q'] ?? '70';

        $scheme = $parts['scheme'] ?? 'https';
        $path = $parts['path'] ?? '';

        return $scheme.'://'.$parts['host'].$path.'?'.http_build_query($query);
    }
}
