<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use HasUniqueSlug;

    protected $attributes = ['is_published' => true, 'download_count' => 0];

    protected $fillable = ['title', 'slug', 'category', 'description', 'file', 'file_name', 'file_size', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'file_size' => 'integer', 'download_count' => 'integer'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function extension(): string
    {
        return strtoupper(pathinfo($this->file_name ?: $this->file, PATHINFO_EXTENSION));
    }

    public function humanSize(): string
    {
        return Media::humanSize((int) $this->file_size);
    }
}
