<?php

namespace App\Models;

use App\Enums\ApplicationPackage;
use App\Enums\ApplicationStatus;
use App\Enums\ContactMethod;
use Database\Factories\ScholarshipApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'scholarship_id',
    'scholarship_title',
    'package',
    'package_price',
    'package_currency',
    'name',
    'email',
    'phone',
    'contact_method',
    'status',
    'admin_notes',
])]
class ScholarshipApplication extends Model
{
    /** @use HasFactory<ScholarshipApplicationFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'package' => ApplicationPackage::class,
            'package_price' => 'decimal:2',
            'contact_method' => ContactMethod::class,
            'status' => ApplicationStatus::class,
        ];
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function scopeStatus(Builder $query, ApplicationStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function applicantWhatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone) ?: '';

        if ($digits === '') {
            return null;
        }

        return 'https://wa.me/'.$digits;
    }

    public function formattedPackagePrice(): ?string
    {
        if ($this->package_price === null) {
            return null;
        }

        return Package::formatPrice(
            (float) $this->package_price,
            (string) ($this->package_currency ?: 'USD'),
        );
    }
}
