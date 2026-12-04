<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
        protected $fillable = [
        'title',
        'author',
        'publisher',
        'category',
        'stock',
        'shelf',
    ];

    public function loan()
    {
        return $this->hasMany(Loan::class);
    }
}
