<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';
    protected $fillable = [
        'nama_customer',
        'alamat',
        'no_telp'
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_customer');
    }
}
