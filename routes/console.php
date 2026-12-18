<?php

use App\Models\Order;
use App\Support\TemplateRegistry;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('templates:sync', function (TemplateRegistry $registry) {
    $synced = $registry->sync();
    $this->info('Synced templates: '.implode(', ', $synced));
})->purpose('Register/refresh invitation templates from resources/views/components/invitation/*/manifest.json');

Artisan::command('orders:expire', function () {
    $count = Order::where('status', Order::STATUS_PENDING)
        ->where('expires_at', '<', now())
        ->update(['status' => Order::STATUS_EXPIRED]);
    $this->info("Expired {$count} pending orders.");
})->purpose('Mark unpaid orders past their expiry as expired');

Schedule::command('orders:expire')->everyFifteenMinutes();
Schedule::command('queue:prune-failed --hours=168')->daily();
