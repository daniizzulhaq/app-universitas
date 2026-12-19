<?php

namespace App\Models;

use App\Casts\CleanHtml;
use App\Models\Concerns\HasUniqueSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasUniqueSlug;

    protected $attributes = ['is_published' => true, 'sort_order' => 0];

    protected $fillable = ['section', 'slug', 'title', 'excerpt', 'content', 'image', 'sort_order', 'is_published'];

    protected function casts(): array
    {
        return ['content' => CleanHtml::class, 'is_published' => 'boolean', 'sort_order' => 'integer'];
    }

    protected function slugScope(): array
    {
        return ['section'];
    }

    /** Slug Page hanya unik per section, jadi admin memakai id. */
    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function imageUrl(): ?string
    {
        return Media::url($this->image);
    }

    public function url(): string
    {
        return route('page.show', [$this->section, $this->slug]);
    }
}
