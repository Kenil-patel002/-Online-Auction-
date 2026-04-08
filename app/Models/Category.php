<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;


class Category extends Model
{
    use HasFactory;

    // Add fields which you want to allow mass assignment
    protected $fillable = [
        'name',
        'image', // agar image file name DB ma store karva chhe to
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
