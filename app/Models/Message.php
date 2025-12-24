<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'device_id',
        'sender',
        'recipient',
        'content',
        'status',
        'error_message',
    ];

    /**
     * Get the user that owns this message
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the device that sent this message
     */
    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    /**
     * Check if message was sent successfully
     */
    public function isSent(): bool
    {
        return in_array($this->status, ['sent', 'delivered']);
    }

    /**
     * Check if message failed
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Check if message is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
