<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    protected $manager;

    public function __construct()
    {
        // إنشاء مدير الصور مع GD driver
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * رفع وقص الصورة
     */
    public function uploadAndCrop(UploadedFile $file, $directory = 'images', $width = 500, $height = 500)
    {
        // إنشاء اسم فريد للصورة
        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

        // قراءة الصورة
        $image = $this->manager->read($file->path());

        // معلومات الصورة الأصلية
        $originalInfo = [
            'width' => $image->width(),
            'height' => $image->height(),
            'size' => $file->getSize(), // بالبايت
            'mime_type' => $file->getMimeType(),
            'original_name' => $file->getClientOriginalName()
        ];

        // قص الصورة (crop) من المنتصف وتغيير الحجم
        $image->cover($width, $height);

        // حفظ الصورة
        $path = $directory . '/' . $filename;
        $imageData = $image->toJpeg(85); // تحويل إلى JPEG بجودة 85%

        Storage::disk('public')->put($path, $imageData);

        return [
            'path' => $path,
            'filename' => $filename,
            'url' => asset('storage/' . $path),
            'cropped_size' => [
                'width' => $width,
                'height' => $height
            ],
            'original_info' => $originalInfo
        ];
    }

    /**
     * إنشاء صور بأحجام مختلفة (thumbnails)
     */
    public function createThumbnails(UploadedFile $file, $directory = 'images')
    {
        $sizes = [
            'thumbnail' => ['width' => 150, 'height' => 150],
            'medium' => ['width' => 300, 'height' => 300],
            'large' => ['width' => 800, 'height' => 600]
        ];

        $results = [];
        $originalImage = $this->manager->read($file->path());

        foreach ($sizes as $sizeName => $dimensions) {
            $filename = $sizeName . '_' . uniqid() . '_' . time() . '.jpg';
            $path = $directory . '/' . $filename;

            // نسخ الصورة وتغيير حجمها
            $resizedImage = clone $originalImage;
            $resizedImage->cover($dimensions['width'], $dimensions['height']);

            $imageData = $resizedImage->toJpeg(85);
            Storage::disk('public')->put($path, $imageData);

            $results[$sizeName] = [
                'path' => $path,
                'url' => asset('storage/' . $path),
                'width' => $dimensions['width'],
                'height' => $dimensions['height']
            ];
        }

        return $results;
    }

    /**
     * الحصول على معلومات الصورة
     */
    public function getImageInfo(UploadedFile $file)
    {
        $image = $this->manager->read($file->path());

        return [
            'width' => $image->width(),
            'height' => $image->height(),
            'size' => $file->getSize(),
            'size_human' => $this->formatBytes($file->getSize()),
            'mime_type' => $file->getMimeType(),
            'extension' => $file->getClientOriginalExtension(),
            'original_name' => $file->getClientOriginalName(),
            'aspect_ratio' => round($image->width() / $image->height(), 2)
        ];
    }

    /**
     * تحويل حجم الملف إلى صيغة مفهومة
     */
    private function formatBytes($size, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }

        return round($size, $precision) . ' ' . $units[$i];
    }

    /**
     * حذف الصورة
     */
    public function deleteImage($path)
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        return false;
    }

    /**
     * تغيير حجم الصورة فقط (بدون قص)
     */
    public function resizeImage(UploadedFile $file, $directory = 'images', $maxWidth = 800, $maxHeight = 600)
    {
        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
        $image = $this->manager->read($file->path());

        // تصغير الصورة مع الاحتفاظ بالنسبة
        $image->scale($maxWidth, $maxHeight);

        $path = $directory . '/' . $filename;
        $imageData = $image->toJpeg(85);
        Storage::disk('public')->put($path, $imageData);

        return [
            'path' => $path,
            'url' => asset('storage/' . $path),
            'width' => $image->width(),
            'height' => $image->height()
        ];
    }
}
