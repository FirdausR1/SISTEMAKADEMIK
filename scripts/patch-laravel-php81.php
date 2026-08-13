<?php

/*
 * Laravel 6 treats PHP 8.1's interface-signature deprecations as exceptions.
 * Apply this only after Composer has installed the framework, before Artisan
 * package discovery boots it.
 */
$handleExceptionsFile = __DIR__.'/../vendor/laravel/framework/src/Illuminate/Foundation/Bootstrap/HandleExceptions.php';
$optionalFile = __DIR__.'/../vendor/laravel/framework/src/Illuminate/Support/Optional.php';

$patches = [
    $handleExceptionsFile => [
        'if (error_reporting() & $level) {' => 'if ((error_reporting() & $level) && ! in_array($level, [E_DEPRECATED, E_USER_DEPRECATED], true)) {',
    ],
    $optionalFile => [
        'public function offsetExists($key)' => 'public function offsetExists($key): bool',
        'public function offsetSet($key, $value)' => 'public function offsetSet($key, $value): void',
        'public function offsetUnset($key)' => 'public function offsetUnset($key): void',
    ],
];

foreach ($patches as $file => $replacements) {
    if (! file_exists($file)) {
        continue;
    }

    $contents = file_get_contents($file);

    foreach ($replacements as $original => $replacement) {
        if (strpos($contents, $replacement) !== false) {
            continue;
        }

        if (strpos($contents, $original) === false) {
            fwrite(STDERR, "Unable to apply the Laravel PHP 8.1 compatibility patch for {$file}.\n");
            continue;
        }

        $contents = str_replace($original, $replacement, $contents);
    }

    file_put_contents($file, $contents);
}
