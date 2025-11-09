<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name','slug','image','description','sort_order','is_featured','active'];
    protected $casts   = ['is_featured'=>'boolean','active'=>'boolean'];
    protected $appends = ['image_url'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function getImageUrlAttribute(): string
    {
        $raw = trim((string) ($this->image ?? ''));
        if ($raw === '') {
            return asset('images/placeholder.png');
        }

        // URL tuyệt đối
        if (preg_match('#^https?://#i', $raw)) {
            return $raw;
        }

        // Chuẩn hoá
        $p = ltrim(str_replace('\\','/',$raw), '/');

        // ✅ Nếu chỉ là tên file, auto-prefix vào thư mục categories/
        if ($p !== '' && strpos($p, '/') === false) {
            $p = 'categories/' . $p;
        }

        // Bỏ 'public/' nếu có
        if (Str::startsWith($p, 'public/')) {
            $p = substr($p, 7);
        }

        // storage/app/public
        if (Storage::disk('public')->exists($p)) {
            return Storage::url($p); // /storage/...
        }

        // public/storage (đã symlink)
        if (file_exists(public_path('storage/'.$p))) {
            return asset('storage/'.$p);
        }

        // đã là storage/...
        if (Str::startsWith($p, 'storage/')) {
            return asset($p);
        }

        // public/...
        if (file_exists(public_path($p))) {
            return asset($p);
        }

        // Fallback
        return asset('images/placeholder.png');
    }
}
