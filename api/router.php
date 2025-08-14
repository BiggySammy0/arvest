<?php
$request = trim($_SERVER['REQUEST_URI'], '/');
$request = strtok($request, '?');

// If no URL path, load index.php
if ($request === '') {
    require __DIR__ . '/index.php';
    exit;
}

// Serve existing files directly (CSS, JS, images, PHP)
$filePath = __DIR__ . '/' . $request;
if (file_exists($filePath) && !is_dir($filePath)) {
    return false; // Let Vercel handle it
}

// Load PHP file without .php in URL
$phpFile = __DIR__ . '/' . $request . '.php';
if (file_exists($phpFile)) {
    require $phpFile;
    exit;
}

// Page not found
http_response_code(404);
echo "<h1>404 Not Found</h1>";
