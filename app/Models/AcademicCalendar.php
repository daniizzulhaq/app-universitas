<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicCalendar extends Model
{
    protected $fillable = ['academic_year', 'semester', 'title', 'start_date', 'end_date', 'description'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function dateRange(): string
    {
        $start = $this->start_date->translatedFormat('d M Y');

        if (! $this->end_date || $this->end_date->equalTo($this->start_date)) {
            return $start;
        }

        return $start.' – '.$this->end_date->translatedFormat('d M Y');
    }

    public function isOngoing(): bool
    {
        return today()->between($this->start_date, $this->end_date ?? $this->start_date);
    }
}
