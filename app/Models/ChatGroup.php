<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ChatGroup extends Model
{
    protected $fillable = [
        'name',
        'target_key',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'chat_group_user');
    }
}