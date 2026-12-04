<?php

declare(strict_types=1);

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function (): void {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('queue:prune-failed --hours=168')->daily();
Schedule::command('queue:prune-batches --hours=48')->daily();

if (config('padukuhan.cron_queue_worker', false)) {
    Schedule::command('queue:work --queue=high,default,broadcasts --stop-when-empty --tries=3 --timeout=30 --max-time=50')
        ->everyMinute()
        ->withoutOverlapping(2);
}
