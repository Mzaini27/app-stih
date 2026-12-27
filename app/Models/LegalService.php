<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegalService extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'tipe',
        'ringkasan',
        'isi',
        'jadwal_kontak',
        'gambar',
        'sumber_referensi',
        'status',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}
