<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Channel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function providers(): HasMany
    {
        return $this->hasMany(Provider::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'preferred_channel_id');
    }
}
