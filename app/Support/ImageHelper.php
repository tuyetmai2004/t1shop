<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageHelper
{
    /**
     * Trả về URL ảnh tuyệt đối:
     * - Nếu là http/https -> trả nguyên
     * - Nếu là đường trong storage/public -> trả asset('storage/...')
     * - Nếu rỗng -> trả placeholder
     */
   public static function resolve(?string $raw = null): string

    {
        $raw = (string) $raw;

        if ($raw === '') {
            return asset('images/placeholder.png');
        }

        // URL tuyệt đối
        if (preg_match('#^https?://#i', $raw)) {
            return $raw;
        }

        // Chuẩn hoá "public/"
        $rel = ltrim(preg_replace('#^public/#', '', $raw), '/');

        return asset('storage/'.$rel);
    }

    /**
     * Đoán ảnh cho Category:
     * - ưu tiên field image
     * - nếu không có -> đoán theo slug/name trong storage/public/categories
     */
    public static function category($category): string
    {
        // 1. Nếu có sẵn url
        $url = data_get($category, 'img_url')
            ?? data_get($category, 'image_url_resolved')
            ?? data_get($category, 'image_url');

        if ($url) {
            return self::resolve($url);
        }

        // 2. Nếu có cột image -> kiểm tra trong disk public
        $img = data_get($category, 'image');
        if ($img) {
            $path = ltrim($img, '/');
            if (!Str::startsWith($path, 'categories/')) {
                $path = 'categories/'.$path;
            }
            if (Storage::disk('public')->exists($path)) {
                return asset('storage/'.$path);
            }
        }

        // 3. Đoán theo slug/name
        $base = Str::slug(data_get($category, 'slug') ?: data_get($category, 'name', 'category'));
        foreach (['jpg','png','webp','jpeg'] as $ext) {
            $guess = "categories/{$base}.{$ext}";
            if (Storage::disk('public')->exists($guess)) {
                return asset('storage/'.$guess);
            }
        }

        // 4. fallback
        return asset('images/placeholder-category.jpg');
    }

    /**
     * Lấy ảnh sản phẩm: thử lần lượt các field thường gặp
     */
    public static function product($product): string
    {
        $raw = data_get($product, 'image_url_resolved')
            ?? data_get($product, 'image_url')
            ?? data_get($product, 'image')
            ?? data_get($product, 'hinh')
            ?? '';

        return self::resolve($raw);
    }
}
