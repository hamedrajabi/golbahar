<?php

namespace App\Http\Controllers\manage\Concerns;

trait UploadsImages
{
    /**
     * Store an uploaded image under public/images/{folder} and return its filename.
     *
     * @param \Illuminate\Http\UploadedFile|null $file
     * @param string $folder
     * @return string|null
     */
    protected function uploadImage($file, $folder)
    {
        if (! $file || ! $file->isValid()) {
            return null;
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $mimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        $extension = strtolower($file->getClientOriginalExtension());
        $mime = $file->getMimeType();

        if (! in_array($extension, $allowed) || ! in_array($mime, $mimes) || $file->getSize() > 4096 * 1024) {
            return null;
        }

        $filename = date('YmdHis') . rand(100, 999) . '.' . $extension;

        $directory = public_path("images/{$folder}");
        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $file->move($directory, $filename);

        return $filename;
    }

    /**
     * Upload an array of files and return the DB image_other structure.
     *
     * @param array|null $files
     * @param string $folder
     * @return array
     */
    protected function uploadImageOther($files, $folder)
    {
        $items = [];

        if ($files) {
            foreach ($files as $file) {
                $name = $this->uploadImage($file, $folder);
                if ($name) {
                    $items[] = ['id' => $name];
                }
            }
        }

        return $items;
    }

    /**
     * Encode a list of filenames into the DB image_other structure.
     */
    protected function imagesToJson(array $names)
    {
        return json_encode(array_map(function ($name) {
            return ['id' => $name];
        }, array_values($names)), JSON_UNESCAPED_UNICODE);
    }

    /**
     * Keep only names that really exist in public/images/{folder}
     * (files uploaded beforehand via the Ajax uploader).
     */
    protected function resolveImages(array $names, $folder)
    {
        $resolved = [];

        foreach ($names as $name) {
            $name = basename((string) $name);

            if ($name !== '' && ! in_array($name, $resolved)
                && is_file(public_path("images/{$folder}/{$name}"))) {
                $resolved[] = $name;
            }
        }

        return $resolved;
    }

    /**
     * Safely delete an image file from public/images/{folder}.
     *
     * @param string $folder
     * @param string|null $filename
     * @return void
     */
    protected function deleteImage($folder, $filename)
    {
        if (! $filename) {
            return;
        }

        $filename = basename($filename);
        $path = public_path("images/{$folder}/{$filename}");

        if (is_file($path)) {
            unlink($path);
        }
    }
}
