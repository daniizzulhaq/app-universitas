<?php

namespace App\Models;

use App\Casts\CleanHtml;
use App\Models\Concerns\HasUniqueSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasUniqueSlug;

    protected $attributes = ['is_published' => true];

    protected $fillable = ['category_id', 'user_id', 'title', 'slug', 'excerpt', 'content', 'image', 'is_published', 'published_at'];

    protected function casts(): array
    {
        return ['content' => CleanHtml::class, 'is_published' => 'boolean', 'published_at' => 'datetime'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeLatestPublished(Builder $query): void
    {
        $query->orderByDesc('published_at')->orderByDesc('id');
    }

    public function imageUrl(): ?string
    {
        return Media::url($this->image);
    }

    public function summary(int $limit = 160): string
    {
        return $this->excerpt ?: Str::limit(trim(strip_tags((string) $this->content)), $limit);
    }
}
