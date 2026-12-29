<?php

namespace App\Models;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasUuids, Notifiable;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'phone_number', 'email', 'password', 'role', 'account_status', 'mfa_secret', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token', 'mfa_secret'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => UserRole::class,
            'account_status' => AccountStatus::class,
            'last_login_at' => 'datetime',
        ];
    }

    public function warehouse() { return $this->hasOne(Warehouse::class, 'owner_user_id'); }
    public function pharmacy() { return $this->hasOne(Pharmacy::class, 'owner_user_id'); }
    public function salesRep() { return $this->hasOne(SalesRep::class, 'user_id'); }
}