<?php

namespace App\Services;

use App\Models\Image as ImageModel;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Facades\Image as InterventionImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public function uploadImage(UploadedFile $file, array $albumIds = [], string $privacyLevel = 'public'): ImageModel
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $file->storeAs('images', $filename, 'public');

        // Also copy to public directory for direct access (needed for production)
        try {
            if (!file_exists(public_path('images'))) {
                if (!mkdir(public_path('images'), 0775, true) && !is_dir(public_path('images'))) {
                    throw new \Exception('Failed to create images directory');
                }
            }
            if (!copy($file->getRealPath(), public_path('images/' . $filename))) {
                throw new \Exception('Failed to copy image file');
            }
        } catch (\Exception $e) {
            Log::warning('Failed to save image to public directory', ['error' => $e->getMessage()]);
            // Continue execution - we still have the storage version
        }

        $image = InterventionImage::make($file);

        $thumbnail = clone $image;
        $thumbnail->resize(600, null, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        $thumbnail->save(storage_path("app/public/thumbnails/{$filename}"));

        // Also save thumbnail to public directory for direct access
        try {
            if (!file_exists(public_path('thumbnails'))) {
                if (!mkdir(public_path('thumbnails'), 0775, true) && !is_dir(public_path('thumbnails'))) {
                    throw new \Exception('Failed to create thumbnails directory');
                }
            }
            if (!$thumbnail->save(public_path("thumbnails/{$filename}"))) {
                throw new \Exception('Failed to save thumbnail file');
            }
        } catch (\Exception $e) {
            Log::warning('Failed to save thumbnail to public directory', ['error' => $e->getMessage()]);
            // Continue execution - we still have the storage version
        }

        $exif = [];
        try {
            $exif = @exif_read_data($file->path()) ?: [];
            $exif = array_filter($exif, 'is_scalar');
        } catch (\Exception) {
            //
        }

        $imageModel = ImageModel::create([
            'filename' => $filename,
            'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'mime_type' => $file->getMimeType(),
            'width' => $image->width(),
            'height' => $image->height(),
            'size_bytes' => $file->getSize(),
            'exif_data' => $exif,
            'user_id' => Auth::id(),
            'privacy_level' => $privacyLevel,
            // legacy album_id unused for new many-to-many
        ]);

        if (!empty($albumIds)) {
            $imageModel->albums()->syncWithoutDetaching($albumIds);
        }

        return $imageModel;
    }
}
