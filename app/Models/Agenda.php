<?php

namespace App\Models;

use App\Casts\CleanHtml;
use App\Models\Concerns\HasUniqueSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasUniqueSlug;

    protected $attributes = ['is_published' => true];

    protected $fillable = ['title', 'slug', 'description', 'location', 'image', 'start_at', 'end_at', 'is_published'];

    protected function casts(): array
    {
        return ['description' => CleanHtml::class, 'start_at' => 'datetime', 'end_at' => 'datetime', 'is_published' => 'boolean'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /** Agenda yang belum selesai. */
    public function scopeUpcoming(Builder $query): void
    {
        $query->published()
            ->where(fn (Builder $q) => $q->where('start_at', '>=', today())->orWhere('end_at', '>=', now()))
            ->orderBy('start_at');
    }

    public function imageUrl(): ?string
    {
        return Media::url($this->image);
    }
}
