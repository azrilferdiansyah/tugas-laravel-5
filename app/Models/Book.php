<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi
    protected $fillable = [
        'title',
        'author_id',
        'genre_id',
        'published_year',
        'isbn',
        'summary',
        'is_active',
    ];

    // Relasi: Book dimiliki oleh Author
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    // Relasi: Book dimiliki oleh Genre
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}
