<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EditorUploadRequest;
use App\Support\Media;
use Illuminate\Http\JsonResponse;

/** Menerima gambar yang disisipkan di editor Trix. */
class EditorUploadController extends Controller
{
    public function __invoke(EditorUploadRequest $request): JsonResponse
    {
        $path = $request->file('file')->store('editor/'.now()->format('Y/m'), 'public');

        return response()->json(['url' => Media::url($path)]);
    }
}
