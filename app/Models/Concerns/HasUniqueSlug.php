<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Membuat slug unik otomatis dari kolom sumber (default: title).
 * Model bisa override slugSourceColumn() dan slugScope() (mis. Page unik per section).
 */
trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model) {
            $source = $model->{$model->slugSourceColumn()};
            $base = Str::slug($model->slug ?: $source) ?: Str::lower(Str::random(8));

            if ($model->exists && ! $model->isDirty('slug') && ! $model->isDirty($model->slugSourceColumn()) && $model->slug) {
                return;
            }

            $model->slug = $model->generateUniqueSlug(Str::limit($base, 180, ''));
        });
    }

    public function slugSourceColumn(): string
    {
        return 'title';
    }

    /** Kolom tambahan yang membatasi keunikan slug. */
    protected function slugScope(): array
    {
        return [];
    }

    protected function generateUniqueSlug(string $base): string
    {
        $slug = $base;
        $i = 2;

        while ($this->slugExists($slug)) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    protected function slugExists(string $slug): bool
    {
        $query = static::query()->where('slug', $slug);

        foreach ($this->slugScope() as $column) {
            $query->where($column, $this->{$column});
        }

        if ($this->exists) {
            $query->whereKeyNot($this->getKey());
        }

        return $query->exists();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
