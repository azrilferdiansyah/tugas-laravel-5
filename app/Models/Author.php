<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi (fillable)
    protected $fillable = [
        'name',
        'biography',
        'birth_year',
        'nationality',
    ];

    // Relasi: Author punya banyak Book
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
