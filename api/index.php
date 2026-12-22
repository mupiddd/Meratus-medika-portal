<?php

declare(strict_types=1);

// Ensure writable /tmp cache directories exist in Vercel serverless runtime
foreach ([
    '/tmp/views',
    '/tmp/cache',
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

require __DIR__ . '/../public/index.php';
