<?php

declare(strict_types=1);

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function asset(string $path): string {
    $base = rtrim((require __DIR__ . '/../config.php')['base_url'], '/');
    $path = '/' . ltrim($path, '/');
    return $base . $path;
}

function upload_path(string $filename): string {
    $config = require __DIR__ . '/../config.php';
    return $config['upload_dir'] . '/' . $filename;
}

function ensure_upload_dir(): void {
    $config = require __DIR__ . '/../config.php';
    if (!is_dir($config['upload_dir'])) {
        mkdir($config['upload_dir'], 0775, true);
    }
}

function handle_upload(string $field, array $allowedExt = ['jpg','jpeg','png','gif','webp']): ?string {
    ensure_upload_dir();
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $tmp = $_FILES[$field]['tmp_name'];
    $name = basename($_FILES[$field]['name']);
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        throw new RuntimeException('Invalid file type');
    }
    $slug = bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = upload_path($slug);
    if (!move_uploaded_file($tmp, $dest)) {
        throw new RuntimeException('Failed to move uploaded file');
    }
    return $slug;
}

