<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'phone_number',
        'status',
        'webhook_url',
        'webhook_type',
        'deepseek_api_key',
        'gemini_api_key',
<<<<<<< HEAD
        'chatgpt_api_key',
        'groq_api_key',
        'claude_api_key',
        'zepai_api_key',
=======
        'zepai_api_key',
        'chatgpt_api_key',
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
        'session_data',
        'last_connected_at',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'last_connected_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns this device
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get messages sent from this device
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Check if device is connected
     */
    public function isConnected(): bool
    {
        return $this->status === 'connected';
    }

    /**
     * Check if device is pending connection
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if device is disconnected
     */
    public function isDisconnected(): bool
    {
        return $this->status === 'disconnected';
    }

    public function logs()
    {
        return $this->hasMany(DeviceLog::class);
    }
}
