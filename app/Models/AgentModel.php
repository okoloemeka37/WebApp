<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class AgentModel extends Authenticatable
{
    protected $table = 'agents';

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
}
