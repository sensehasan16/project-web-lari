<?php

define('LARAVEL_START', microtime(true));

// Bootstrapping Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$event = App\Models\Event::find(3);
if (!$event) {
    echo "Event ID 3 not found.\n";
    exit;
}

echo "Event: {$event->name}\n";
$coupons = $event->coupons()->where('is_active', true)->get();
echo "Coupons count: " . $coupons->count() . "\n";
foreach ($coupons as $c) {
    echo " - Code: {$c->code}, Active: {$c->is_active}, Valid: " . ($c->isValid() ? 'yes' : 'no') . "\n";
}
