<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\UploadedFile;

class Album extends Model
{
    use HasUniqueSlug;

    protected $attributes = ['is_published' => true];

    protected $fillable = ['title', 'slug', 'description', 'event_date', 'is_published'];

    protected function casts(): array
    {
        return ['event_date' => 'date', 'is_published' => 'boolean'];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('sort_order')->orderBy('id');
    }

    public function cover(): HasOne
    {
        return $this->hasOne(Photo::class)->oldestOfMany('sort_order');
    }

    /** @param  array<int, UploadedFile>  $files */
    public function addPhotos(array $files): void
    {
        $order = (int) Photo::query()->where('album_id', $this->id)->max('sort_order');

        foreach ($files as $file) {
            $this->photos()->create([
                'image' => $file->store("gallery/{$this->id}", 'public'),
                'sort_order' => ++$order,
            ]);
        }
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
