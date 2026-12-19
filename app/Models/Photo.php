<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Photo extends Model
{
    protected $fillable = ['album_id', 'image', 'caption', 'sort_order'];

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function scopeFromPublishedAlbums(Builder $query): void
    {
        $query->whereHas('album', fn (Builder $q) => $q->published());
    }

    public function url(): ?string
    {
        return Media::url($this->image);
    }
}
