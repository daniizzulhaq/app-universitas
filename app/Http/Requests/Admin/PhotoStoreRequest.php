<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PhotoStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('album'));
    }

    public function rules(): array
    {
        return [
            'photos' => ['required', 'array', 'max:30'],
            'photos.*' => ['image', 'max:4096'],
        ];
    }

    public function attributes(): array
    {
        return ['photos' => 'foto', 'photos.*' => 'foto'];
    }
}
