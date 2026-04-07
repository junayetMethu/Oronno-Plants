<?php

/**
 * Download plant images from CDN for the seeder
 * Run this script: php download_plant_images.php
 */

$images = [
    'monstera.jpg' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'snake-plant.jpg' => 'https://images.unsplash.com/photo-1571896349842-33c7a7462e7d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'pothos.jpg' => 'https://images.unsplash.com/photo-1485955989548-2911b6b3a5c7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'peace-lily.jpg' => 'https://images.unsplash.com/photo-1490750967868-88aa448c9589?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'aloe-vera.jpg' => 'https://images.unsplash.com/photo-1548248422-9a1b2c9d2e5c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'echeveria.jpg' => 'https://images.unsplash.com/photo-1509428642791-6d9a8a1a1f8c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'jade-plant.jpg' => 'https://images.unsplash.com/photo-1455390582262-034cbe9a6b0f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'fiddle-leaf-fig.jpg' => 'https://images.unsplash.com/photo-1548248422-9a1b2c9d2e5c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'rubber-plant.jpg' => 'https://images.unsplash.com/photo-1485955989548-2911b6b3a5c7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'zz-plant.jpg' => 'https://images.unsplash.com/photo-151868932874-2c7626e8e8b0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'english-ivy.jpg' => 'https://images.unsplash.com/photo-1596485013354-1b2e5a2b6d3c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'spider-plant.jpg' => 'https://images.unsplash.com/photo-1548248422-9a1b2c9d2e5c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'boston-fern.jpg' => 'https://images.unsplash.com/photo-1509428642791-6d9a8a1a1f8c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'bird-of-paradise.jpg' => 'https://images.unsplash.com/photo-1548248422-9a1b2c9d2e5c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'dracaena.jpg' => 'https://images.unsplash.com/photo-1509428642791-6d9a8a1a1f8c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'philodendron.jpg' => 'https://images.unsplash.com/photo-1548248422-9a1b2c9d2e5c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'succulent-mix.jpg' => 'https://images.unsplash.com/photo-1509428642791-6d9a8a1a1f8c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'orchid.jpg' => 'https://images.unsplash.com/photo-1485955989548-2911b6b3a5c7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
    'bamboo-palm.jpg' => 'https://images.unsplash.com/photo-1548248422-9a1b2c9d2e5c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80',
];

$targetDir = __DIR__ . '/public/images/plants';

// Create directory if it doesn't exist
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
    echo "Created directory: $targetDir\n";
}

echo "Downloading plant images...\n";

foreach ($images as $filename => $url) {
    $filepath = $targetDir . '/' . $filename;
    
    echo "Downloading $filename...\n";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
    
    $imageData = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && $imageData) {
        file_put_contents($filepath, $imageData);
        echo "✓ Downloaded $filename\n";
    } else {
        echo "✗ Failed to download $filename (HTTP: $httpCode)\n";
    }
}

echo "\nDownload complete!\n";
echo "Now run: php artisan db:seed --class=PlantSeederWithImages\n";
