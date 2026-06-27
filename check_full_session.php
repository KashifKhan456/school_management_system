<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$sessions = DB::table('sessions')->where('user_id', 1)->limit(1)->get();
foreach ($sessions as $s) {
    echo "Session ID: " . $s->id . "\n";
    echo "User ID: " . $s->user_id . "\n";
    echo "\nFull Payload (base64):\n" . $s->payload . "\n\n";
    
    $decoded = base64_decode($s->payload);
    echo "Decoded payload (first 500 chars):\n" . substr($decoded, 0, 500) . "\n";
    
    echo "\nUnserialized:\n";
    $unserialized = unserialize($decoded);
    print_r($unserialized);
}
