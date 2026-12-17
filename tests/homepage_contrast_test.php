<?php
$css = file_get_contents(__DIR__ . '/../assets/css/style.css');

$failures = [];

function check(bool $condition, string $message): void
{
    global $failures;
    if (!$condition) {
        $failures[] = $message;
    }
}

preg_match('/\.section-dark p\s*\{[^}]*color:\s*rgba\(\s*255\s*,\s*255\s*,\s*255\s*,\s*([0-9.]+)\s*\)/s', $css, $match);
check(isset($match[1]) && (float) $match[1] >= 0.9, 'IBN section paragraph text must be at least 90% opaque white');

if ($failures !== []) {
    fwrite(STDERR, implode(PHP_EOL, $failures) . PHP_EOL);
    exit(1);
}

echo "OK" . PHP_EOL;
