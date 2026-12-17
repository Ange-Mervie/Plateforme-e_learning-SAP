<?php
session_start();

require_once __DIR__ . '/../config/app.php';

$failures = [];

function check(bool $condition, string $message): void
{
    global $failures;
    if (!$condition) {
        $failures[] = $message;
    }
}

$_GET = [];
$_COOKIE = ['elevate_lang' => 'en'];
$_SESSION = [];
check(current_lang() === 'en', 'current_lang() should use the persistent language cookie when the session is empty');

if ($failures !== []) {
    fwrite(STDERR, implode(PHP_EOL, $failures) . PHP_EOL);
    exit(1);
}

echo "OK" . PHP_EOL;
