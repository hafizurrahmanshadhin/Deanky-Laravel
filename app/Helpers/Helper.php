<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class Helper {
    /**
     * Upload a file to the specified folder with a given name.
     *
     * @param UploadedFile $file The file to be uploaded.
     * @param string $folder The folder where the file should be uploaded.
     * @param string $name The name to be given to the uploaded file.
     * @return string|null The path to the uploaded file or null if the upload fails.
     */
    public static function fileUpload($file, string $folder, string $name): ?string {
        if (!$file->isValid()) {
            return null;
        }

        $extension = $file->extension();
        $fileTypeFolder = 'images'; // Default folder for images

        // If the file is a video, change the folder name to 'videos'
        if (in_array($extension, ['mp4', 'avi', 'mov'])) {
            $fileTypeFolder = 'videos';
        }

        // Generate the file name
        $fileName = Str::slug($name) . '.' . $extension;
        $path = public_path('uploads/' . $folder . '/' . $fileTypeFolder);

        // Create the folder if it doesn't exist
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        // Move the file to the correct path
        $file->move($path, $fileName);

        return 'uploads/' . $folder . '/' . $fileTypeFolder . '/' . $fileName;
    }

    /**
     * Delete a file or image at the specified path.
     *
     * @param string $path The path to the file to be deleted.
     * @return void
     */
    public static function fileDelete(string $path): void {
        if (file_exists($path)) {
            unlink($path);
        }
    }

    /**
     * Generate a unique slug for a given model and title.
     *
     * @param Model $model The model to check for existing slugs.
     * @param string $title The title to generate the slug from.
     * @return string The unique slug.
     */
    public static function makeSlug($model, string $title): string {
        $slug = Str::slug($title);
        while ($model::where('slug', $slug)->exists()) {
            $randomString = Str::random(5);
            $slug         = Str::slug($title) . '-' . $randomString;
        }
        return $slug;
    }

    /**
     * Generate a JSON response.
     *
     * @param bool $status The status of the response (true for success, false for failure).
     * @param string $message The message to include in the response.
     * @param int $code The HTTP status code for the response.
     * @param mixed $data Optional additional data to include in the response.
     * @return JsonResponse The JSON response.
     */
    public static function jsonResponse(bool $status, string $message, int $code, $data = null): JsonResponse {
        $response = [
            'status'  => $status,
            'message' => $message,
            'code'    => $code,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }
        return response()->json($response, $code);
    }
}
