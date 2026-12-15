<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerServiceMessage extends Model
{
    protected $fillable = ['user_id', 'message', 'admin_reply', 'status', 'attachment_path'];
    protected $hidden = ['attachment_path'];
    protected $appends = ['attachment_url'];

    public function user() { return $this->belongsTo(User::class); }

    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->attachment_path
            ? route('client.customer-service.attachment', $this)
            : null;
    }
}
