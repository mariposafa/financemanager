<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category; 
use Carbon\Carbon;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'type',
        'category_id',   // ← changed from 'category' to match the controller & dropdown
        'amount',
        'notes',
    ];

    protected $casts = [
        'date' => 'datetime',  // ← use 'datetime' instead of 'date' for format() support
        'amount' => 'decimal:2',
    ];

    // ✅ Relationship to Category (important for dropdown to work)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Optional: custom accessor (only if you want safety)
    public function getDateAttribute($value)
    {
        return Carbon::parse($value);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
