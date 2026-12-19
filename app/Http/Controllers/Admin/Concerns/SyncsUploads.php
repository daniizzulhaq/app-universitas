<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait SyncsUploads
{
    /**
     * Simpan file baru (dan hapus yang lama), hapus jika dicentang "remove_{field}",
     * atau pertahankan file saat ini.
     */
    protected function syncUpload(Request $request, string $field, string $folder, ?string $current = null): ?string
    {
        if ($request->hasFile($field)) {
            $this->deleteFile($current);

            return $request->file($field)->store($folder, 'public');
        }

        if ($request->boolean("remove_{$field}")) {
            $this->deleteFile($current);

            return null;
        }

        return $current;
    }

    protected function deleteFile(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http')) {
            Storage::disk('public')->delete($path);
        }
    }

    protected function deleteModelFiles(Model $model, array $fields): void
    {
        foreach ($fields as $field) {
            $this->deleteFile($model->{$field});
        }
    }
}
