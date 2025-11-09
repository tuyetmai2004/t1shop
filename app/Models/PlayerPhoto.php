<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerPhoto extends Model
{
    protected $fillable = ['player_id','path','type','is_primary','sort_order'];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function getUrlAttribute(): string
    {
        $p = trim((string)($this->path ?? ''));
        if ($p !== '' && preg_match('/^https?:\/\//i', $p)) return $p;
        $p = ltrim(str_replace('\\','/',$p), '/');
        return $p !== '' ? asset('storage/'.$p) : asset('images/placeholder.png');
    }
}
