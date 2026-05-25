<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'code', 'address', 'phone'])]
class Opd extends Model
{
    /**
     * Get the users associated with this OPD.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the guests associated with this OPD.
     */
    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }
}
