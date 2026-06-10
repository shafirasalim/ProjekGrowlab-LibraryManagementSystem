<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';
    protected $primaryKey = 'book_id';

    protected $fillable = [
        'bk_title', 'bk_name', 'publisher', 'author', 
        'bk_num', 'pub_date', 'stat_id'
    ];

    protected $casts = [
        'pub_date' => 'date',
    ];

    // Sesuai migrasi book_statuses: 1 Book punya 1 Status
    public function bookStatus()
    {
        return $this->hasOne(BookStatus::class, 'book_id');
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'book_id');
    }
}