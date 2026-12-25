<?php

namespace App\Models;

use App\Enums\ContactChannel;
use Database\Factories\ContactLinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'channel',
    'title',
    'url',
    'sort_order',
])]
class ContactLink extends Model
{
    /** @use HasFactory<ContactLinkFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'channel' => ContactChannel::class,
            'sort_order' => 'integer',
        ];
    }

    public function scopeChannel(Builder $query, ContactChannel $channel): Builder
    {
        return $query->where('channel', $channel);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public static function whatsapp(): ?self
    {
        return static::query()
            ->channel(ContactChannel::Whatsapp)
            ->ordered()
            ->first();
    }

    /**
     * @return list<self>
     */
    public static function groups(ContactChannel $channel): array
    {
        return static::query()
            ->channel($channel)
            ->ordered()
            ->get()
            ->all();
    }
}
