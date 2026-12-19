<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Mews\Purifier\Facades\Purifier;

/**
 * Membersihkan HTML dari editor (Trix) dengan HTMLPurifier setiap kali
 * atribut di-set, sehingga yang tersimpan di database selalu aman.
 */
class CleanHtml implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return $value;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if (blank($value)) {
            return null;
        }

        return Purifier::clean((string) $value);
    }
}
