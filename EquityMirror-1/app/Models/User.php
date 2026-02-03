<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'master' or 'follower'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function accounts()
    {
        return $this->hasMany(Account::class);
    }

    public function trades()
    {
        return $this->hasMany(Trade::class);
    }

    public function riskProfile()
    {
        return $this->hasOne(RiskProfile::class);
    }
}