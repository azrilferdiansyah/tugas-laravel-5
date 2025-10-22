<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi mass assignment
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    // Relasi: Genre punya banyak Book
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
