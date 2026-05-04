<?php

namespace App\Http\Controllers;

use App\Services\Notification\NotificationService;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct(
        protected NotificationService $service
    ) {}

    public function markAsRead(int $id)
    {
        $user = Auth::user();
        
        if (!$user) {
            return back()->with('error', 'Unauthorized');
        }

        $this->service->markAsRead($id, $user);
        
        return back();
    }

    public function markAllAsRead()
    {
        $user = Auth::user();
        
        if (!$user) {
            return back()->with('error', 'Unauthorized');
        }

        $this->service->markAllAsRead($user);
        
        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca');
    }
}
