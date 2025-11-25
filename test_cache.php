<?php

$cacheDir = __DIR__.'/bootstrap/cache';

echo "Cache directory: $cacheDir\n";
echo "Directory exists: " . (is_dir($cacheDir) ? 'YES' : 'NO') . "\n";
echo "Directory writable: " . (is_writable($cacheDir) ? 'YES' : 'NO') . "\n";
echo "Directory readable: " . (is_readable($cacheDir) ? 'YES' : 'NO') . "\n";

$packagesFile = $cacheDir . '/packages.php';
$servicesFile = $cacheDir . '/services.php';

echo "\npackages.php exists: " . (file_exists($packagesFile) ? 'YES' : 'NO') . "\n";
echo "services.php exists: " . (file_exists($servicesFile) ? 'YES' : 'NO') . "\n";

if (file_exists($packagesFile)) {
    echo "packages.php readable: " . (is_readable($packagesFile) ? 'YES' : 'NO') . "\n";
    echo "packages.php writable: " . (is_writable($packagesFile) ? 'YES' : 'NO') . "\n";
}

// Try to write
$testWrite = @file_put_contents($cacheDir . '/test.txt', 'test');
echo "\nCan write test file: " . ($testWrite !== false ? 'YES' : 'NO') . "\n";

if ($testWrite) {
    @unlink($cacheDir . '/test.txt');
}
