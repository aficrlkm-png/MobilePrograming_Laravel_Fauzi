<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
        'descriptions',
        'price',
        'stock',
    ];

    // Accessor otomatis mengubah angka ke format mata uang Rupiah di halaman index
    public function getFormatPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}