<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    public function record(
        $model,
        string $action,
        ?string $description = null,
        ?array $changes = null,
        ?int $userId = null
    ) {
        $resolvedUserId = $userId
            ?? Auth::user()?->id
            ?? ($model->owner_id ?? null)
            ?? ($model->user_id ?? null);

        return ActivityLog::create([
            'loggable_type' => get_class($model),
            'loggable_id'   => $model->id,
            'user_id'       => $resolvedUserId,
            'action'        => $action,
            'description'   => $description,
            'changes'       => $changes,
        ]);
    }

    public function for($model)
    {
        return ActivityLog::where('loggable_type', get_class($model))
            ->where('loggable_id', $model->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
}
