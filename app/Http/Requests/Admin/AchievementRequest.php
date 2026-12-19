<?php

namespace App\Http\Requests\Admin;

use App\Models\Achievement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('achievement');

        return $item ? $this->user()->can('update', $item) : $this->user()->can('create', Achievement::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'alpha_dash', 'max:180', Rule::unique('achievements')->ignore($this->route('achievement'))],
            'student_name' => ['required', 'string', 'max:255'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'level' => ['nullable', Rule::in(Achievement::LEVELS)],
            'rank' => ['nullable', 'string', 'max:60'],
            'organizer' => ['nullable', 'string', 'max:200'],
            'achieved_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'is_published' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'nama prestasi', 'student_name' => 'nama mahasiswa', 'level' => 'tingkat', 'rank' => 'peringkat'];
    }
}
