<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi Eloquent: User hasMany Karya.
     * Mendapatkan semua karya yang didaftarkan oleh user ini.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function karyas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Karya::class);
    }

    /**
     * Relasi Eloquent: User hasMany PurchasedLicense.
     * Mendapatkan semua pembelian lisensi yang dilakukan oleh user ini.
     */
    public function purchasedLicenses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PurchasedLicense::class, 'buyer_id');
    }
}
