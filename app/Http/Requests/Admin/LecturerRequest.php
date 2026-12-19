<?php

namespace App\Http\Requests\Admin;

use App\Models\Lecturer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LecturerRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('lecturer');

        return $item ? $this->user()->can('update', $item) : $this->user()->can('create', Lecturer::class);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'nidn' => ['nullable', 'string', 'max:30', Rule::unique('lecturers')->ignore($this->route('lecturer'))],
            'functional_position' => ['nullable', 'string', 'max:60'],
            'education' => ['nullable', 'string', 'max:120'],
            'expertise' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:120'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama', 'study_program_id' => 'program studi', 'functional_position' => 'jabatan fungsional', 'education' => 'pendidikan'];
    }
}
