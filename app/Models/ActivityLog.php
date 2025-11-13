<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    /**
     * Nome della tabella associata
     */
    protected $table = 'activity_logs';

    /**
     * Attributi assegnabili in massa
     */
    protected $fillable = [
        'user_id',
        'action',
    ];

    /**
     * Relazione: un log appartiene ad un utente
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}