<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookStatus extends Model
{
    use HasFactory;

    protected $table = 'book_statuses';
    protected $primaryKey = 'stat_id';

    protected $fillable = [
        'book_id', 'status_name'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}