<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;


    protected $table = 'books';


    protected $fillable = [
        'title',
        'author',
        'isbn',
        'genre',
        'published_year',
        'status',
    ];


    protected $casts = [
        'published_year' => 'integer',
        'status' => 'string',
    ];
}
