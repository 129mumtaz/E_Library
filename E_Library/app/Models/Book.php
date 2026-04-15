<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}
