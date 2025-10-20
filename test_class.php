<?php
require __DIR__.'/vendor/autoload.php';

echo "Testing class existence...\n";

// Test 1: Cek class exists
if (class_exists('App\Http\Controllers\MainPhotoController')) {
    echo "✅ MainPhotoController class exists!\n";
} else {
    echo "❌ MainPhotoController class NOT found!\n";
}

// Test 2: Cek file location
$controllerPath = __DIR__.'/app/Http/Controllers/MainPhotoController.php';
if (file_exists($controllerPath)) {
    echo "✅ MainPhotoController.php file exists!\n";
    
    // Test 3: Cek file content
    $content = file_get_contents($controllerPath);
    if (strpos($content, 'class MainPhotoController') !== false) {
        echo "✅ MainPhotoController class definition found!\n";
    } else {
        echo "❌ MainPhotoController class definition NOT found in file!\n";
    }
} else {
    echo "❌ MainPhotoController.php file NOT found!\n";
}