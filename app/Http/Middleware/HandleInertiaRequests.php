<?php

namespace App\Http\Middleware;

use App\Models\KpActivity;
use App\Services\Notification\NotificationService;
use Exception;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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
        $user = Auth::user();

        if ($user) {
            $user->load('roles');
        }

        $notificationData = $this->getNotificationData($user);
        
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user,
                'roles' => $user ? $user->roles->pluck('name') : [],
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'notifications' => [
                'list' => $notificationData['notifications'] ?? [],
                'unread_count' => $notificationData['unread_count'] ?? 0,
            ],
        ];
    }

    private function getNotificationData($user): array
    {
        if (!$user) {
            return ['notifications' => [], 'unread_count' => 0];
        }

        try {
            $service = app(NotificationService::class);
            return $service->getUserNotifications($user, 10);
        } catch (Exception $e) {
            Log::error('Failed to get notifications: ' . $e->getMessage());
            return ['notifications' => [], 'unread_count' => 0];
        }
    }
}
