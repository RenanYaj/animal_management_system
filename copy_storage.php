<?php
/**
 * Script to copy storage files to public directory for hosting
 * Run this script on your hosting server to fix profile picture issues
 */

echo "Starting storage copy process...\n";

$sourceDir = __DIR__ . '/storage/app/public/profile_pictures/';
$targetDir = __DIR__ . '/public/storage/profile_pictures/';

// Create target directory if it doesn't exist
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
    echo "Created directory: $targetDir\n";
}

// Check if source directory exists
if (!is_dir($sourceDir)) {
    echo "ERROR: Source directory does not exist: $sourceDir\n";
    exit(1);
}

// Get all files from source directory
$files = glob($sourceDir . '*');
$copiedCount = 0;
$errorCount = 0;

foreach ($files as $file) {
    if (is_file($file)) {
        $filename = basename($file);
        $targetFile = $targetDir . $filename;
        
        if (copy($file, $targetFile)) {
            echo "Copied: $filename\n";
            $copiedCount++;
        } else {
            echo "ERROR: Failed to copy $filename\n";
            $errorCount++;
        }
    }
}

echo "\nCopy process completed!\n";
echo "Files copied: $copiedCount\n";
echo "Errors: $errorCount\n";

if ($errorCount === 0) {
    echo "SUCCESS: All files copied successfully!\n";
    echo "Profile pictures should now work on your hosting.\n";
} else {
    echo "WARNING: Some files failed to copy. Check permissions.\n";
}
?>
