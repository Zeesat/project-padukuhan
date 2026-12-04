<?php

declare(strict_types=1);

namespace App\Http\Controllers\Resident;

use App\Actions\Notification\MarkNotificationReadAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Resident\UpdateNotificationPreferencesRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filter = (string) $request->query('filter', 'all');

        $query = match ($filter) {
            'unread' => $user->unreadNotifications(),
            'read' => $user->readNotifications(),
            default => $user->notifications(),
        };

        $notifications = $query->latest()->paginate(15)->withQueryString();

        return view('pages.resident.notifications', [
            'user' => $user,
            'notifications' => $notifications,
            'filter' => in_array($filter, ['all', 'unread', 'read'], true) ? $filter : 'all',
            'unreadCount' => $user->unreadNotifications()->count(),
        ]);
    }

    public function markRead(Request $request, string $id, MarkNotificationReadAction $action): RedirectResponse
    {
        $targetPath = $action->handle($request->user(), $id);

        return redirect()->to($targetPath);
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }

    public function updatePreferences(UpdateNotificationPreferencesRequest $request): RedirectResponse
    {
        $request->user()->update($request->preferences());

        return back()->with('success', 'Preferensi notifikasi email berhasil diperbarui.');
    }
}
