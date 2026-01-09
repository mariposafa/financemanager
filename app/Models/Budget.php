<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = ['user_id', 'category_id', 'period', 'amount'];

    public function category() {
        return $this->belongsTo(Category::class);
    }
}
