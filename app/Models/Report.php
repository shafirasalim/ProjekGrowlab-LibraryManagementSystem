<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'reports';
    protected $primaryKey = 'report_id';

    protected $fillable = [
        'trans_id', 'borrowing_id', 'report_date'
    ];

    protected $casts =[
        'report_date' => 'date'
    ];

    public function transacation()
    {
        return $this->belongsTo(Transaction::class, 'trans_id');
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class, 'borrowing_id');
    }
}
