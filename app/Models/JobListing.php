<?php

namespace App\Models;

use App\Models\Concerns\HasCoverImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable([
    'title',
    'slug',
    'excerpt',
    'description',
    'requirements',
    'company',
    'location',
    'workplace_type',
    'employment_type',
    'experience_level',
    'salary',
    'deadline',
    'linkedin_url',
    'image_url',
    'is_featured',
    'is_published',
])]
class JobListing extends Model
{
    use HasCoverImage;

    public const CARD_COLUMNS = [
        'id',
        'slug',
        'title',
        'excerpt',
        'description',
        'company',
        'location',
        'workplace_type',
        'employment_type',
        'experience_level',
        'salary',
        'deadline',
        'image_url',
        'is_featured',
        'is_published',
    ];

    public const WORKPLACE_TYPES = [
        'remote' => 'عن بُعد',
        'hybrid' => 'هجين',
        'onsite' => 'حضوري',
    ];

    public const EMPLOYMENT_TYPES = [
        'full_time' => 'دوام كامل',
        'part_time' => 'دوام جزئي',
        'internship' => 'تدريب',
        'contract' => 'عقد مؤقت',
    ];

    public const EXPERIENCE_LEVELS = [
        'internship' => 'تدريب / حديث تخرج',
        'entry' => 'مبتدئ',
        'mid' => 'متوسط',
        'senior' => 'خبير',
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

    public function requirementsList(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->requirements) ?: [])
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    public function workplaceLabel(): string
    {
        return self::WORKPLACE_TYPES[$this->workplace_type] ?? $this->workplace_type;
    }

    public function employmentLabel(): string
    {
        return self::EMPLOYMENT_TYPES[$this->employment_type] ?? $this->employment_type;
    }

    public function experienceLabel(): string
    {
        return self::EXPERIENCE_LEVELS[$this->experience_level] ?? $this->experience_level;
    }

    public function isOpen(): bool
    {
        return $this->deadline === null || $this->deadline->endOfDay()->gte(now());
    }

    protected function defaultCoverUrl(): string
    {
        return 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1400&q=80';
    }

    public function seoDescription(): string
    {
        $text = $this->excerpt ?: strip_tags((string) $this->description);

        return Str::limit(trim(preg_replace('/\s+/', ' ', $text) ?: $this->title), 155);
    }

    public function schemaEmploymentType(): string
    {
        return match ($this->employment_type) {
            'part_time' => 'PART_TIME',
            'internship' => 'INTERN',
            'contract' => 'CONTRACTOR',
            default => 'FULL_TIME',
        };
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'job';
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
}
