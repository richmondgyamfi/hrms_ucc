<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRequestComment extends Model
{
    protected $fillable = [
        'service_request_id',
        'user_id',
        'body',
        'status_change',
    ];

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isStatusChange(): bool
    {
        return $this->status_change !== null;
    }
}
