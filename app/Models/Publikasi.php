<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Publikasi extends Model
{
    protected $fillable = [
        'user_id', 'platform_id', 'kategori_id', 'judul_konten',
        'tanggal_tayang', 'link_publikasi', 'bukti_foto', 'keterangan',
    ];

    protected $casts = ['tanggal_tayang' => 'date', 'user_id' => 'integer'];

    public function user()     { return $this->belongsTo(User::class); }
    public function platform() { return $this->belongsTo(Platform::class); }
    public function kategori() { return $this->belongsTo(Kategori::class); }

    public function bolehDiubahOleh(User $user): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'staff' && $this->user_id === $user->id);
    }

    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['dari'] ?? null, fn ($q, $v) => $q->whereDate('tanggal_tayang', '>=', $v))
            ->when($f['sampai'] ?? null, fn ($q, $v) => $q->whereDate('tanggal_tayang', '<=', $v))
            ->when($f['platform_id'] ?? null, fn ($q, $v) => $q->where('platform_id', $v))
            ->when($f['kategori_id'] ?? null, fn ($q, $v) => $q->where('kategori_id', $v));
    }
}