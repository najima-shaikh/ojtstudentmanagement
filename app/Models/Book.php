<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['isbn', 'title', 'author', 'publisher', 'category', 'total_copies', 'available_copies', 'shelf_location'];

    public function issues() { return $this->hasMany(BookIssue::class); }
}
