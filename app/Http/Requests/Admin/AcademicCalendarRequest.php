<?php

namespace App\Http\Requests\Admin;

use App\Models\AcademicCalendar;
use Illuminate\Foundation\Http\FormRequest;

class AcademicCalendarRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('calendar');

        return $item ? $this->user()->can('update', $item) : $this->user()->can('create', AcademicCalendar::class);
    }

    public function rules(): array
    {
        return [
            'academic_year' => ['required', 'string', 'max:20', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => ['nullable', 'in:Ganjil,Genap,Pendek'],
            'title' => ['required', 'string', 'max:200'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return ['academic_year.regex' => 'Format tahun akademik: 2026/2027.'];
    }

    public function attributes(): array
    {
        return ['academic_year' => 'tahun akademik', 'title' => 'kegiatan', 'start_date' => 'tanggal mulai', 'end_date' => 'tanggal selesai'];
    }
}
