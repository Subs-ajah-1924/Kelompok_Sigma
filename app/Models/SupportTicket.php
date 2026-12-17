<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicket extends Model
{
    protected $fillable = ['user_id', 'category', 'subject', 'description', 'attachment_path', 'status', 'admin_reply', 'admin_read_at', 'user_read_at'];

    protected $casts = ['admin_read_at' => 'datetime', 'user_read_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
