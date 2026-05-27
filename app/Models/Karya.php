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
        'jenis_karya',
        'deskripsi',
        'file_hash',
        'file_path',
        'ipfs_hash',
        'wallet_address',
        'tx_hash',
        'status',
        'klausul_lisensi',
        'signature_image',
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

    /**
     * Relasi Eloquent: Karya hasMany PurchasedLicense.
     * Mendapatkan semua pembelian lisensi untuk karya ini.
     */
    public function purchasedLicenses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PurchasedLicense::class);
    }
}
