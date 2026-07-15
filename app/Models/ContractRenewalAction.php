<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContractRenewalAction extends Model
{
    protected $fillable = [
        'contract_renewal_id',
        'stage',
        'actor_id',
        'action',
        'comment',
    ];

    public function contractRenewal(): BelongsTo
    {
        return $this->belongsTo(ContractRenewal::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
