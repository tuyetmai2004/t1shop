<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Team extends Model
{
    protected $fillable = ['name','slug','game','logo','featured','sort_order'];

    protected static function booted()
    {
        static::saving(function ($m) {
            if (!$m->slug) $m->slug = Str::slug($m->name);
        });
    }

    public function players()
    {
        return $this->hasMany(Player::class);
    }

    public function getLogoUrlAttribute(): string
    {
        $p = trim((string)($this->logo ?? ''));
        if ($p !== '' && preg_match('/^https?:\/\//i', $p)) return $p;
        $p = ltrim(str_replace('\\','/',$p), '/');
        return $p !== '' ? asset('storage/'.$p) : asset('images/placeholder.png');
    }
}
