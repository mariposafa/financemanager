<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleRequest extends Model
{
    protected $fillable = ['email', 'requested_role', 'status', 'requested_by'];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}