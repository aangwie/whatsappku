<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'package_id',
        'package_expired_at',
        'api_key',
        'phone_number',
        'device_limit',
        'is_active',
        'is_device_active',
        'activation_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'package_expired_at' => 'datetime',
            'is_active' => 'boolean',
            'is_device_active' => 'boolean',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is client
     */
    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    /**
     * Generate a unique API key
     */
    public static function generateApiKey(): string
    {
        do {
            $key = Str::random(64);
        } while (self::where('api_key', $key)->exists());

        return $key;
    }

    /**
     * Get devices for this user
     */
    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    /**
     * Get messages for this user
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Check if user can add more devices
     */
    public function canAddDevice(): bool
    {
        if (!$this->is_device_active) {
            return false;
        }
        return $this->devices()->count() < $this->device_limit;
    }

    /**
     * Get connected devices count
     */
    public function connectedDevicesCount(): int
    {
        return $this->devices()->where('status', 'connected')->count();
    }

    /**
     * Get contact groups for this user
     */
    public function contactGroups()
    {
        return $this->hasMany(ContactGroup::class);
    }

    /**
     * Get contacts for this user
     */
    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    /**
     * Get the package that the user belongs to.
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function orders()
    {
        return $this->hasMany(PackageOrder::class);
    }

    /**
     * Check if user can send a message based on their package limit and expiration
     */
    public function canSendMessage(): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if (!$this->package) {
            return false;
        }

        // Check expiration
        if ($this->package_expired_at && $this->package_expired_at->isPast()) {
            return false;
        }

        $totalMessagesCount = $this->messages()->count();

        return $totalMessagesCount < $this->package->message_limit;
    }

    /**
     * Get remaining messages count
     */
    public function getRemainingMessagesCount(): int
    {
        if ($this->isAdmin()) {
            return 999999;
        }

        if (!$this->package) {
            return 0;
        }

        $totalMessagesCount = $this->messages()->count();
        $remaining = $this->package->message_limit - $totalMessagesCount;

        return $remaining > 0 ? $remaining : 0;
    }
}
