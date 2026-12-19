<?php

namespace App\Models;

use App\Casts\CleanHtml;
use App\Models\Concerns\HasUniqueSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Announcement extends Model
{
    use HasUniqueSlug;

    protected $attributes = ['is_published' => true, 'is_important' => false];

    protected $fillable = ['title', 'slug', 'content', 'attachment', 'is_important', 'is_published', 'published_at', 'expires_at'];

    protected function casts(): array
    {
        return ['content' => CleanHtml::class,
            'is_important' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'expires_at' => 'date',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    /** Pengumuman yang masih berlaku (belum kedaluwarsa). */
    public function scopeActive(Builder $query): void
    {
        $query->published()
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhereDate('expires_at', '>=', today()));
    }

    public function attachmentUrl(): ?string
    {
        return Media::url($this->attachment);
    }

    public function summary(int $limit = 140): string
    {
        return Str::limit(trim(strip_tags((string) $this->content)), $limit);
    }
}
