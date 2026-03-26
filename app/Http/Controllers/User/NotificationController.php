<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);
        return view('user.notifications.index', compact('notifications'));
    }

    public function unreadCount(): JsonResponse
    {
        return response()->json([
            'count' => auth()->user()->notifications()->where('is_read', false)->count()
        ]);
    }

    public function markAllRead(Request $request)
    {
        auth()->user()->notifications()->update(['is_read' => true]);
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }
        return back();
    }
}
