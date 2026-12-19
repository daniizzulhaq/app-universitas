<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-settings');
    }

    /** Definisi field untuk grup yang sedang disimpan. */
    public function fields(): array
    {
        return config("settings.groups.{$this->route('group')}.fields", []);
    }

    public function rules(): array
    {
        $rules = [];

        foreach ($this->fields() as $key => $field) {
            $rules[$key] = $field['rules'] ?? ['nullable'];

            if ($field['type'] === 'image') {
                $rules["remove_{$key}"] = ['boolean'];
            }
        }

        return $rules;
    }

    public function attributes(): array
    {
        return collect($this->fields())->map(fn (array $f) => strtolower($f['label']))->all();
    }
}
