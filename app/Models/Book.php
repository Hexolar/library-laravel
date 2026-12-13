<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    public $timestamps = false;
    protected $fillable = ['category_id', 'branch_id', 'title', 'author', 'copies'];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function loans() {
        return $this->hasMany(Loan::class);
    }
}
