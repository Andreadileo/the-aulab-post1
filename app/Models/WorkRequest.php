<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkRequest extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'name',
        'email',
        'role',
        'message',
        'cv_path',
        'status',
        'processed_by',
        'processed_at',
        'user_id',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    // Utente che ha inviato la candidatura (può essere null)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Admin che ha gestito la richiesta
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
