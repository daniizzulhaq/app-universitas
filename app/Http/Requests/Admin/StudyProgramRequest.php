<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('studyProgram');

        return $item ? $this->user()->can('update', $item) : $this->user()->can('create', StudyProgram::class);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'alpha_dash', 'max:180', Rule::unique('study_programs')->ignore($this->route('studyProgram'))],
            'degree' => ['required', Rule::in(array_keys(StudyProgram::DEGREES))],
            'code' => ['nullable', 'string', 'max:20'],
            'accreditation' => ['nullable', 'string', 'max:40'],
            'accreditation_sk' => ['nullable', 'string', 'max:255'],
            'head_name' => ['nullable', 'string', 'max:150'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'vision_mission' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama program studi', 'degree' => 'jenjang', 'head_name' => 'ketua program studi'];
    }
}
