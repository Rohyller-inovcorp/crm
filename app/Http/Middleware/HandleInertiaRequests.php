<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Models\GoogleAccount;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $userId = $request->user()?->id;
        $googleConnected = $userId
            ? GoogleAccount::where('user_id', $userId)->exists()
            : false;

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'google' => [
                'connected' => $googleConnected,
            ],
        ];
    }
}
