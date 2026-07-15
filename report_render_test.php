<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
if (! $user) {
    echo "no-user\n";
    exit(1);
}

auth()->login($user);
$html = view('reports.index', ['truckflowReports' => []])->render();
echo 'workshop_section=' . strpos($html, 'Workshop & Stock Reports') . PHP_EOL;
echo 'workshop_inventory=' . strpos($html, 'Workshop Inventory') . PHP_EOL;
