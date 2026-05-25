<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['opd_id', 'name', 'institution', 'phone', 'purpose', 'meet_with', 'notes'])]
class Guest extends Model
{
    /**
     * Get the OPD/Instansi associated with this guest.
     */
    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }
}
