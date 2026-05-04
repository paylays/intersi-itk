<?php

namespace App\Traits;

trait ServesStorageFiles
{
    protected function serveFile(array $pathMap, string $type)
    {
        $path = $pathMap[$type] ?? null;

        if (! $path) {
            abort(404);
        }

        $filePath = storage_path('app/public/'.$path);

        if (! file_exists($filePath)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        return response()->file($filePath);
    }
}
