<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $table = 'borrowings';
    protected $primaryKey = 'borrowing_id';

    protected $fillable = [
        'book_id', 'stud_id', 'date_borrowed', 'date_return'
    ];

    protected $casts = [
        'date_borrowed' => 'date',
        'date_return' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'stud_id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class, 'borrowing_id');
    }

    public function reports()
    {
        return $this->hasMany(Reports::class, 'borrowing_id');
    }
}