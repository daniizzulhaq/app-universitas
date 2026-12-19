<?php

namespace App\Http\Requests\Admin;

use App\Models\Leader;
use Illuminate\Foundation\Http\FormRequest;

class LeaderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('leader');

        return $item ? $this->user()->can('update', $item) : $this->user()->can('create', Leader::class);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:150'],
            'period' => ['nullable', 'string', 'max:40'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama', 'position' => 'jabatan', 'period' => 'periode'];
    }
}
