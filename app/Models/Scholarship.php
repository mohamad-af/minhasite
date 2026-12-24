<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable([
    'title',
    'slug',
    'excerpt',
    'description',
    'conditions',
    'benefits',
    'country',
    'organization',
    'degree_level',
    'funding_type',
    'language',
    'deadline',
    'registration_url',
    'image_url',
    'is_featured',
    'is_published',
])]
class Scholarship extends Model
{
    /** @use HasFactory<\Database\Factories\ScholarshipFactory> */
    use HasFactory;

    public const DEGREE_LEVELS = [
        'bachelor' => 'بكالوريوس',
        'master' => 'ماجستير',
        'phd' => 'دكتوراه',
        'diploma' => 'دبلوم',
        'any' => 'جميع المراحل',
    ];

    public const FUNDING_TYPES = [
        'full' => 'ممولة بالكامل',
        'partial' => 'ممولة جزئياً',
        'tuition' => 'إعفاء من الرسوم',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where(function (Builder $builder) {
            $builder->whereNull('deadline')
                ->orWhereDate('deadline', '>=', now()->toDateString());
        });
    }

    public function conditionsList(): array
    {
        return $this->linesFrom($this->conditions);
    }

    public function benefitsList(): array
    {
        return $this->linesFrom($this->benefits);
    }

    public function degreeLabel(): string
    {
        return self::DEGREE_LEVELS[$this->degree_level] ?? $this->degree_level;
    }

    public function fundingLabel(): string
    {
        return self::FUNDING_TYPES[$this->funding_type] ?? $this->funding_type;
    }

    public function isOpen(): bool
    {
        return $this->deadline === null || $this->deadline->endOfDay()->gte(now());
    }

    public function daysRemaining(): ?int
    {
        if ($this->deadline === null) {
            return null;
        }

        return (int) now()->startOfDay()->diffInDays($this->deadline->startOfDay(), false);
    }

    public function deadlineStatusLabel(): string
    {
        $days = $this->daysRemaining();

        if ($days === null) {
            return 'مفتوح باستمرار';
        }

        if ($days < 0) {
            return 'انتهى الموعد';
        }

        if ($days === 0) {
            return 'آخر يوم للتقديم';
        }

        if ($days === 1) {
            return 'متبقي يوم واحد';
        }

        if ($days <= 10) {
            return 'متبقي '.$days.' أيام';
        }

        return 'متبقي '.$days.' يوماً';
    }

    public function coverUrl(): string
    {
        if (filled($this->image_url)) {
            return $this->image_url;
        }

        return 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1400&q=80';
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'scholarship';
        }

        $slug = $base;
        $i = 2;

        while (
            static::query()
                ->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    private function linesFrom(?string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $value) ?: [])
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
