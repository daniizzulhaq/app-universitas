<?php

namespace App\Http\Requests\Admin;

use App\Models\Album;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('album');

        return $item ? $this->user()->can('update', $item) : $this->user()->can('create', Album::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'alpha_dash', 'max:180', Rule::unique('albums')->ignore($this->route('album'))],
            'description' => ['nullable', 'string', 'max:1000'],
            'event_date' => ['nullable', 'date'],
            'is_published' => ['boolean'],
            'photos' => ['nullable', 'array', 'max:30'],
            'photos.*' => ['image', 'max:4096'],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'judul album', 'photos.*' => 'foto'];
    }
}
