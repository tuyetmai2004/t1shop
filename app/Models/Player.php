<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Player extends Model
{
    protected $fillable = [
        'team_id','name','slug','role','number','portrait','banner','featured','sort_order'
    ];

    protected static function booted()
    {
        static::saving(function ($m) {
            if (!$m->slug) $m->slug = Str::slug($m->name);
        });
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function photos()
    {
        return $this->hasMany(PlayerPhoto::class);
    }

    public function getPortraitUrlAttribute(): string
    {
        $p = trim((string)($this->portrait ?? ''));
        if ($p !== '' && preg_match('/^https?:\/\//i', $p)) return $p;
        $p = ltrim(str_replace('\\','/',$p), '/');
        return $p !== '' ? asset('storage/'.$p) : asset('images/placeholder.png');
    }

    public function getBannerUrlAttribute(): string
    {
        $p = trim((string)($this->banner ?? ''));
        if ($p !== '' && preg_match('/^https?:\/\//i', $p)) return $p;
        $p = ltrim(str_replace('\\','/',$p), '/');
        return $p !== '' ? asset('storage/'.$p) : asset('images/hero-fallback.jpg');
    }
}
