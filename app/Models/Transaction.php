<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';
    protected $primaryKey = 'trans_id';

    protected $fillable = [
        'trans_name', 'borrowing_id', 'stud_id', 'trans_date'
    ];

    protected $casts = [
        'trans_date' => 'date',
    ];

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class, 'borrowing_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'stud_id');
    }

    public function reports()
    {
        return $this->hasMany(Reports::class, 'trans_id');
    }
}