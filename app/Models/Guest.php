<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Guest extends Model
{
    protected $fillable = ['last_name', 'first_name', 'photo_path', 'status'];

    protected static function booted(): void
    {
        static::creating(fn (Guest $guest) => $guest->token = (string) Str::uuid());
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}