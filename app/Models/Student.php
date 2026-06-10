<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';
    protected $primaryKey = 'stud_id';
    
    protected $fillable = [
        'fname', 'lname', 'gender', 'age', 'contact_id', 
        'stud_email', 'stud_pass'
    ];

    protected $hidden = ['stud_pass'];

    protected $casts = [
        'age' => 'integer',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'stud_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'stud_id');
    }
}