<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$sessions = DB::table('sessions')->limit(2)->get();
foreach ($sessions as $s) {
    echo "Session ID: " . $s->id . "\n";
    echo "User ID: " . ($s->user_id ?? 'NULL') . "\n";
    echo "Payload (first 300 chars): " . substr($s->payload, 0, 300) . "\n";
    echo "---\n";
}
