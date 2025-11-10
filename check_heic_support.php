<?php

echo "=== HEIC Support Check ===\n\n";

// Check if Imagick extension is loaded
if (extension_loaded('imagick')) {
    echo "✅ Imagick extension is loaded\n";
    
    // Check Imagick version
    $imagick = new Imagick();
    $version = $imagick->getVersion();
    echo "   Version: " . $version['versionString'] . "\n";
    
    // Check supported formats
    $formats = $imagick->queryFormats();
    
    echo "\n📋 Supported formats:\n";
    $heicFormats = ['HEIC', 'HEIF', 'AVIF'];
    foreach ($heicFormats as $format) {
        if (in_array($format, $formats)) {
            echo "   ✅ $format is supported\n";
        } else {
            echo "   ❌ $format is NOT supported\n";
        }
    }
    
    echo "\n💡 Note: If HEIC is not supported, photos will be uploaded as-is without conversion.\n";
    echo "   The system will still accept HEIC files, but they may not display in all browsers.\n";
    
} else {
    echo "❌ Imagick extension is NOT loaded\n";
    echo "\n⚠️  HEIC files can still be uploaded, but they won't be converted to JPEG.\n";
    echo "   This means HEIC photos may not display properly in browsers.\n";
    echo "\n📝 To enable HEIC conversion, install ImageMagick and the PHP Imagick extension:\n";
    echo "   1. Download ImageMagick: https://imagemagick.org/script/download.php\n";
    echo "   2. Install PHP Imagick extension\n";
    echo "   3. Restart your web server\n";
}

echo "\n=== PHP Upload Settings ===\n";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "\n";
echo "post_max_size: " . ini_get('post_max_size') . "\n";
echo "max_file_uploads: " . ini_get('max_file_uploads') . "\n";
