<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'email'];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
