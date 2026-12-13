<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'email', 'status', 'phone'];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
