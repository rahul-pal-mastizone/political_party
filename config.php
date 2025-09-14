<?php
// Global configuration
return [
    'env' => getenv('APP_ENV') ?: 'development',
    'base_url' => getenv('BASE_URL') ?: '/',
    'db_path' => __DIR__ . '/storage/app.sqlite',
    'upload_dir' => __DIR__ . '/storage/uploads',
    'session_name' => 'abss_session',
    'csrf_key' => 'change-this-secret-key',
];

