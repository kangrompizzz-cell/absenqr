<?php
if (class_exists('ZipArchive')) {
    echo "✅ ZipArchive IS available. Extension is enabled.";
} else {
    echo "❌ ZipArchive is NOT available. Extension is NOT enabled.";
}
?>