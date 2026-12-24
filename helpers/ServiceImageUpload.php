<?php
declare(strict_types=1);

final class ServiceImageUpload
{
    private const MAX_FILE_SIZE = 10485760;

    public static function store(?array $file, string $collection = 'services'): array
    {
        if (!in_array($collection, ['services', 'gallery', 'employees'], true)) {
            throw new InvalidArgumentException('Unsupported image collection.');
        }

        if ($file === null) {
            throw new ApiException('An image file is required in the "image" field.', 400);
        }

        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            throw new ApiException('The image file must not exceed 10 MB.', 413);
        }
        if ($error !== UPLOAD_ERR_OK) {
            throw new ApiException('The image upload failed. Please select an image and try again.', 400);
        }

        $temporaryPath = $file['tmp_name'] ?? null;
        $fileSize = $file['size'] ?? null;
        if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath)
            || !is_int($fileSize) || $fileSize < 1) {
            throw new ApiException('The uploaded image is invalid.', 400);
        }
        if ($fileSize > self::MAX_FILE_SIZE) {
            throw new ApiException('The image file must not exceed 10 MB.', 413);
        }

        $allowedTypes = [
            'image/jpeg' => '.jpg',
            'image/png' => '.png',
            'image/gif' => '.gif',
            'image/webp' => '.webp',
        ];
        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $fileInfo->file($temporaryPath);
        $imageInfo = getimagesize($temporaryPath);
        if (!is_string($mimeType) || !isset($allowedTypes[$mimeType])
            || $imageInfo === false || ($imageInfo['mime'] ?? null) !== $mimeType) {
            throw new ApiException('Upload a valid JPEG, PNG, GIF, or WebP image.', 400);
        }

        $uploadDirectory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . $collection;
        if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
            throw new RuntimeException('The image upload directory is missing or not writable.');
        }

        $fileName = bin2hex(random_bytes(16)) . $allowedTypes[$mimeType];
        $destination = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;
        if (!move_uploaded_file($temporaryPath, $destination)) {
            throw new RuntimeException('The uploaded image could not be saved.');
        }

        return [
            'image_url' => 'uploads/' . $collection . '/' . $fileName,
            'absolute_path' => $destination,
        ];
    }

    public static function removeManaged(string $imageUrl): bool
    {
        $prefix = null;
        foreach (['uploads/services/', 'uploads/gallery/', 'uploads/employees/'] as $candidate) {
            if (str_starts_with($imageUrl, $candidate)) {
                $prefix = $candidate;
                break;
            }
        }
        if ($prefix === null) {
            return true;
        }

        $fileName = substr($imageUrl, strlen($prefix));
        if (preg_match('/^[a-f0-9]{32}\.(?:jpg|png|gif|webp)$/', $fileName) !== 1) {
            return false;
        }

        $collection = substr($prefix, strlen('uploads/'), -1);
        $path = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . $collection . DIRECTORY_SEPARATOR . $fileName;
        return !is_file($path) || unlink($path);
    }
}
