<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicStorageController extends Controller
{
    /**
     * Serve files from storage/app/public when a storage symlink is missing.
     */
    public function show(string $path)
    {
        $normalizedPath = str_replace('\\', '/', ltrim($path, '/'));

        if (
            $normalizedPath === ''
            || Str::contains($normalizedPath, ["\0", '../', '..\\'])
        ) {
            abort(404);
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($normalizedPath)) {
            abort(404);
        }

        return $disk->response($normalizedPath, null, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
