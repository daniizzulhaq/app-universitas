<?php

namespace App\Models;

use App\Casts\CleanHtml;
use App\Models\Concerns\HasUniqueSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Achievement extends Model
{
    use HasUniqueSlug;

    public const LEVELS = ['Internasional', 'Nasional', 'Provinsi', 'Kabupaten/Kota', 'Internal'];

    protected $attributes = ['is_published' => true];

    protected $fillable = [
        'study_program_id', 'title', 'slug', 'student_name', 'level', 'rank', 'organizer',
        'achieved_at', 'description', 'image', 'is_published',
    ];

    protected function casts(): array
    {
        return ['description' => CleanHtml::class, 'achieved_at' => 'date', 'is_published' => 'boolean'];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function imageUrl(): ?string
    {
        return Media::url($this->image);
    }
}
