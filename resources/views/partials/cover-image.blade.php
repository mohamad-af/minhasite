<img
    class="{{ $class }}"
    src="{{ $model->coverUrl($width ?? 800) }}"
    srcset="{{ $model->coverSrcset() }}"
    sizes="{{ $sizes }}"
    alt="{{ $alt }}"
    width="{{ $width ?? 800 }}"
    height="{{ $height ?? 500 }}"
    loading="{{ $loading ?? 'lazy' }}"
    decoding="async"
    @if (! empty($priority)) fetchpriority="high" @endif
    data-img-fallback
>
