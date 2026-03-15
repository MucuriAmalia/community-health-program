<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Community extends Model
{
    protected $fillable = [
        'name',
        'county',
        'sub_county',
        'ward',
        'village',
        'description',
    ];

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }
}