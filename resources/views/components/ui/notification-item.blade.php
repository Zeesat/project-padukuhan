@props([
    'notification',
])

@php
    $data = $notification->data ?? [];
    $title = $data['title'] ?? 'Pemberitahuan Sistem';
    $message = $data['message'] ?? ($data['pesan'] ?? 'Anda memiliki pembaruan baru.');
    $isUnread = $notification->read_at === null;
@endphp

<div class="notif-item {{ $isUnread ? 'is-unread' : '' }}">
    <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <x-ui.status-indicator
                :tone="$isUnread ? 'info' : 'neutral'"
                :label="$title"
                :description="$notification->created_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') . ' WIB'"
            />
        </div>
        <p style="font-size: 0.9rem; color: var(--color-ink);">{{ $message }}</p>
    </div>

    <div style="flex-shrink: 0; display: flex; align-items: center; gap: 8px;">
        <form method="POST" action="{{ route('notifications.read', $notification->id) }}" style="margin: 0;">
            @csrf
            @method('PATCH')
            <x-ui.button type="submit" :variant="$isUnread ? 'primary' : 'secondary'" size="sm">
                {{ ! empty($data['action_url']) ? 'Buka' : ($isUnread ? 'Tandai Dibaca' : 'Sudah Dibaca') }}
            </x-ui.button>
        </form>
    </div>
</div>
