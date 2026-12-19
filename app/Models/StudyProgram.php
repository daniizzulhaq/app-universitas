<?php

namespace App\Models;

use App\Casts\CleanHtml;
use App\Models\Concerns\HasUniqueSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    use HasUniqueSlug;

    public const DEGREES = ['D3' => 'Diploma Tiga', 'D4' => 'Sarjana Terapan', 'S1' => 'Sarjana', 'S2' => 'Magister', 'S3' => 'Doktor', 'Profesi' => 'Profesi'];

    protected $attributes = ['is_active' => true, 'sort_order' => 0];

    protected $fillable = [
        'name', 'slug', 'degree', 'code', 'accreditation', 'accreditation_sk', 'head_name',
        'excerpt', 'description', 'vision_mission', 'image', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['description' => CleanHtml::class, 'vision_mission' => CleanHtml::class, 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function slugSourceColumn(): string
    {
        return 'name';
    }

    public function lecturers(): HasMany
    {
        return $this->hasMany(Lecturer::class);
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }

    /** Pilihan dropdown: [id => "S1 Manajemen"]. */
    public static function options(): array
    {
        return static::query()->ordered()->get(['id', 'name', 'degree'])
            ->mapWithKeys(fn (self $p) => [$p->id => $p->fullName()])
            ->all();
    }

    public function fullName(): string
    {
        return "{$this->degree} {$this->name}";
    }

    public function imageUrl(): ?string
    {
        return Media::url($this->image);
    }
}
