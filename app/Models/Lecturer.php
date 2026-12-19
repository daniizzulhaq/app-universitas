<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lecturer extends Model
{
    use HasUniqueSlug;

    public const POSITIONS = ['Tenaga Pengajar', 'Asisten Ahli', 'Lektor', 'Lektor Kepala', 'Guru Besar'];

    protected $attributes = ['is_active' => true, 'sort_order' => 0];

    protected $fillable = [
        'study_program_id', 'name', 'slug', 'nidn', 'functional_position', 'education',
        'expertise', 'email', 'photo', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function slugSourceColumn(): string
    {
        return 'name';
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function photoUrl(): ?string
    {
        return Media::url($this->photo);
    }
}
