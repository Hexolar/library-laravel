<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    public $timestamps = false;
    protected $fillable = ['book_id', 'customer_id', 'employee_id', 'loaned_at', 'returned_at'];
    protected $casts = [
        'loaned_at' => 'date',
        'returned_at' => 'date',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
