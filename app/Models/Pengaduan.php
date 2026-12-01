<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';

    public const STATUS = ['diterima', 'diproses', 'selesai'];

    public const KATEGORI = ['AC', 'Lampu', 'Proyektor', 'Toilet', 'Kursi dan Meja', 'Lainnya'];

    protected $fillable = [
        'user_id', 'judul', 'kategori', 'gedung', 'ruangan',
        'deskripsi', 'foto', 'status', 'catatan_petugas',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Kode laporan, contoh: LP-005 */
    protected function kode(): Attribute
    {
        return Attribute::get(fn () => 'LP-' . str_pad((string) $this->id, 3, '0', STR_PAD_LEFT));
    }

    /** Lokasi gabungan, contoh: Gedung A, R. 204 */
    protected function lokasi(): Attribute
    {
        return Attribute::get(fn () => $this->gedung . ', ' . $this->ruangan);
    }
}
