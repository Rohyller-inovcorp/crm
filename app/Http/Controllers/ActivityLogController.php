<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ActivityLogService;
use App\Http\Resources\ActivityLogResource;
class ActivityLogController extends Controller
{
    public function index($type, $id)
    {
        $model = match ($type) {
            'entity' => \App\Models\Entity::findOrFail($id),
            'person' => \App\Models\Person::findOrFail($id),
            'deal'   => \App\Models\Deal::findOrFail($id),
        };

        $logs = app(ActivityLogService::class)->for($model);

        return ActivityLogResource::collection($logs);
    }
}
