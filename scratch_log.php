<?php
$logFile = 'c:/xampp/htdocs/Sistem-Informasi-Akademik-Sekolah-Laravel/storage/logs/laravel.log';
if (!file_exists($logFile)) {
    die("Log file not found");
}
$lines = file($logFile);
$count = count($lines);
$found = 0;
for ($i = $count - 1; $i >= 0; $i--) {
    if (preg_match('/^\[\d{4}-\d{2}-\d{2}/', $lines[$i])) {
        $found++;
        if ($found <= 2) {
            echo "=== ERROR ENTRY " . $found . " ===\n";
            echo implode('', array_slice($lines, $i, min(20, $count - $i))) . "\n";
        } else {
            break;
        }
    }
}
