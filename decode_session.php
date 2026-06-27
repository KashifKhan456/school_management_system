<?php
$payload = 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoid256TlJCY1o4alJDODNDM1R3YXZIYzFjbDJXRGhzU2xCa2pSREFRUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0';

$decoded = base64_decode($payload);
echo "Decoded payload:\n";
echo $decoded . "\n";
echo "\nUnserialized:\n";
print_r(unserialize($decoded));
