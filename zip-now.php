<?php
/**
 * ZIP NOW - Workaround for zipping theme folder via PHP
 */

// Basic security - check if we are in a dev environment or use a simple key
// For simplicity, we just run it. DELETE THIS FILE AFTER USE.

$source = dirname(__FILE__);
$zipName = 'splash-fragrance-updated.zip';
$destination = dirname(dirname($source)) . '/' . $zipName;

if (file_exists($destination)) {
    unlink($destination);
}

$zip = new ZipArchive();
if ($zip->open($destination, ZipArchive::CREATE) !== TRUE) {
    die("Could not open archive");
}

$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($source),
    RecursiveIteratorIterator::LEAVES_ONLY
);

foreach ($files as $name => $file) {
    // Skip directories (they would be added automatically)
    if (!$file->isDir()) {
        // Get real and relative path for current file
        $filePath = $file->getRealPath();
        $relativePath = substr($filePath, strlen($source) + 1);

        // Add current file to archive
        $zip->addFile($filePath, 'splash-fragrance/' . str_replace('\\', '/', $relativePath));
    }
}

$zip->close();

echo "<h1>ZIP Created Successfully!</h1>";
echo "<p>Path: $destination</p>";
echo "<p>Please download it from your root directory or use the file explorer.</p>";
echo "<p><strong>IMPORTANT: Delete this file (zip-now.php) after use for security.</strong></p>";
?>
