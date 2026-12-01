<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\UserNotify;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['firstname', 'lastname', 'username', 'email', 'password', 'dial_code', 'mobile', 'country_name', 'country_code', 'city', 'state', 'zip', 'address'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, UserNotify;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'er_code_send_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function deviceTokens()
    {
        return $this->hasMany(DeviceToken::class);
    }

    public function getFullnameAttribute()
    {
        return trim(($this->firstname ?? '') . ' ' . ($this->lastname ?? ''));
    }

    public function getUsernameAttribute()
    {
        return $this->getRawOriginal('username') ?: $this->getRawOriginal('email');
    }

    public function getMobileNumberAttribute()
    {
        return ($this->dial_code ? '+' . $this->dial_code : '') . ($this->mobile ?? '');
    }
}
