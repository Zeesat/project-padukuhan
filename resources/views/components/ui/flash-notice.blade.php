@php
    $catalog = [
        'success' => [
            'kicker' => 'SUCCESS · BERHASIL',
            'icon' => 'check-circle',
            'role' => 'status',
            'ariaLive' => 'polite',
            'autoDismiss' => 5000,
        ],
        'status' => [
            'kicker' => 'NOTICE · PEMBERITAHUAN',
            'icon' => 'info',
            'role' => 'status',
            'ariaLive' => 'polite',
            'autoDismiss' => 5000,
        ],
        'warning' => [
            'kicker' => 'WARNING · PERINGATAN',
            'icon' => 'alert-triangle',
            'role' => 'status',
            'ariaLive' => 'polite',
            'autoDismiss' => 5000,
        ],
        'error' => [
            'kicker' => 'ERROR · GALAT',
            'icon' => 'alert-circle',
            'role' => 'alert',
            'ariaLive' => 'assertive',
            'autoDismiss' => 0,
        ],
    ];

    $rawItems = [];
    foreach (['success', 'status', 'warning', 'error'] as $key) {
        $value = session($key);
        if (is_string($value) && trim($value) !== '') {
            $rawItems[] = ['type' => $key, 'message' => trim($value)];
        } elseif (is_array($value)) {
            foreach ($value as $entry) {
                if (is_string($entry) && trim($entry) !== '') {
                    $rawItems[] = ['type' => $key, 'message' => trim($entry)];
                }
            }
        }
    }

    // Map legacy 'pesan' flash key if any code still flashes it
    $legacyMessage = session('pesan');
    if (is_string($legacyMessage) && trim($legacyMessage) !== '') {
        $rawItems[] = ['type' => 'success', 'message' => trim($legacyMessage)];
    }

    // Deduplicate identical messages across flash keys
    $seen = [];
    $items = [];
    foreach ($rawItems as $item) {
        $fingerprint = $item['type'].'|'.$item['message'];
        if (isset($seen[$fingerprint])) {
            continue;
        }
        $seen[$fingerprint] = true;
        $items[] = $item;
    }
@endphp

@if (count($items) > 0)
    <div class="flash-stack" data-flash-stack>
        @foreach ($items as $item)
            @php $meta = $catalog[$item['type']]; @endphp
            <div
                class="flash-notice flash-notice--{{ $item['type'] }}"
                role="{{ $meta['role'] }}"
                aria-live="{{ $meta['ariaLive'] }}"
                data-flash-notice
                data-flash-type="{{ $item['type'] }}"
                data-auto-dismiss="{{ $meta['autoDismiss'] }}"
            >
                <span class="flash-notice__icon">
                    <x-ui.icon :name="$meta['icon']" :size="18" />
                </span>
                <div class="flash-notice__body">
                    <span class="flash-notice__kicker">{{ $meta['kicker'] }}</span>
                    <span class="flash-notice__message">{{ $item['message'] }}</span>
                </div>
                <button
                    type="button"
                    class="flash-notice__close"
                    data-flash-close
                    aria-label="Tutup pemberitahuan"
                >
                    <x-ui.icon name="x" :size="16" />
                </button>
            </div>
        @endforeach
    </div>
@endif
