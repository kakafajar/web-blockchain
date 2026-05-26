<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Karya extends Model
{
    /**
     * Kolom yang dapat diisi secara massal (Mass Assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'file_hash',
        'ipfs_hash',
        'wallet_address',
        'tx_hash',
        'status',
        'klausul_lisensi',
    ];

    /**
     * Relasi Eloquent: Karya belongsTo User.
     * Menghubungkan setiap karya dengan user yang mendaftarkannya.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
