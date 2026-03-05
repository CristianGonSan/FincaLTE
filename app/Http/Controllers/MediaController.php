<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    public function show(int $id, Request $request): BinaryFileResponse
    {
        $media = Media::findOrFail($id);
        $conversionName = $request->input('conversion_name', '');

        $this->authorizeMediaAccess($media);
        $path = $this->getExistingMediaPath($media, $conversionName);

        return response()->file(
            $path,
            [
                'Content-Disposition' => 'inline; filename="' . $media->file_name . '"',
                'Content-Type' => $media->mime_type,
            ]
        );
    }

    public function download(int $id, Request $request): BinaryFileResponse
    {
        $media = Media::findOrFail($id);
        $conversionName = $request->input('conversion_name', '');

        $this->authorizeMediaAccess($media);
        $path = $this->getExistingMediaPath($media, $conversionName);

        return response()->download(
            $path,
            $media->file_name
        );
    }

    private function getExistingMediaPath(Media $media, string $conversionName = ''): string
    {
        $path = $media->getPath($conversionName);

        if (!file_exists($path)) {
            abort(404);
        }

        return $path;
    }

    private function authorizeMediaAccess(Media $media): void
    {
        if ($media->disk === 'public') {
            return;
        }

        if (!auth()->check() || !auth()->user()->isEnabled()) {
            abort(403);
        }
    }
}
