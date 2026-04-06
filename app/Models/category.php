<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $fillable = ['name', 'slug'];

    // Ditambahkan: relasi balik agar kategori bisa memiliki banyak produk.
    public function products()
    {
        return $this->hasMany(products::class);
    }
}
