<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchasedLicense extends Model
{
    protected $fillable = [
        'buyer_id',
        'karya_id',
        'price',
        'tx_hash',
    ];

    /**
     * Relasi ke User (Pembeli).
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    /**
     * Relasi ke Karya yang dibeli lisensinya.
     */
    public function karya(): BelongsTo
    {
        return $this->belongsTo(Karya::class, 'karya_id');
    }
}
