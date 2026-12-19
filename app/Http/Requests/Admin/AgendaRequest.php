<?php

namespace App\Http\Requests\Admin;

use App\Models\Agenda;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AgendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('agenda');

        return $item ? $this->user()->can('update', $item) : $this->user()->can('create', Agenda::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'alpha_dash', 'max:180', Rule::unique('agendas')->ignore($this->route('agenda'))],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:200'],
            'image' => ['nullable', 'image', 'max:4096'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'is_published' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'judul', 'start_at' => 'waktu mulai', 'end_at' => 'waktu selesai', 'location' => 'lokasi'];
    }
}
