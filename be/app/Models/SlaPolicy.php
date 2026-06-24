<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlaPolicy extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_type_id',
        'priority_id',
        'response_minutes',
        'resolution_minutes',
    ];

    protected $casts = [
        'response_minutes' => 'integer',
        'resolution_minutes' => 'integer',
    ];

    public function requestType(): BelongsTo
    {
        return $this->belongsTo(RequestType::class);
    }

    public function priority(): BelongsTo
    {
        return $this->belongsTo(RequestPriority::class);
    }
}
