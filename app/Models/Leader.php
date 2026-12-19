<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class Leader extends Model
{
    protected $attributes = ['sort_order' => 0];

    protected $fillable = ['name', 'position', 'period', 'bio', 'photo', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function photoUrl(): ?string
    {
        return Media::url($this->photo);
    }
}
