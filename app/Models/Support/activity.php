<?php

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

if (! function_exists('activity_log')) {
    function activity_log(string $action, ?object $model = null, array $changes = []): void
    {
        try {
            ActivityLog::create([
                'user_id'   => Auth::id(),
                'action'    => $action,
                'model'     => $model ? get_class($model) : null,
                'model_id'  => $model->id ?? null,
                'changes'   => empty($changes) ? null : $changes,
                'ip'        => request()->ip(),
                'user_agent'=> request()->userAgent(),
            ]);
        } catch (\Throwable $e) {
            // evita che un errore di log rompa il flusso
            logger()->warning('ActivityLog failed: '.$e->getMessage());
        }
    }
}