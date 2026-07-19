<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $table = 'vendors';

    protected $fillable = [
        'user_id',
        'vendor_name',
        'address',
        'npwp',
        'phone',
        'company_email',
        'ktp_file',
        'npwp_file',
        'nib_file',
        'akta_file',
        'status',
        'catatan',
    ];

    /**
     * Relasi ke tabel users
     * Satu vendor dimiliki oleh satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}