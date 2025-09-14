<?php

declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';

$pdo = db();

$pdo->beginTransaction();

// Schema
$pdo->exec('CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT UNIQUE NOT NULL,
  password_hash TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT "admin",
  created_at TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS categories (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  slug TEXT UNIQUE NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS sections (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  key TEXT UNIQUE NOT NULL,
  title TEXT NOT NULL,
  position INTEGER NOT NULL DEFAULT 0
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS posts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  title TEXT NOT NULL,
  slug TEXT UNIQUE NOT NULL,
  excerpt TEXT,
  content TEXT,
  image TEXT,
  video_url TEXT,
  type TEXT NOT NULL DEFAULT "text", -- text|image|video
  category_id INTEGER,
  section_key TEXT,
  is_published INTEGER NOT NULL DEFAULT 1,
  published_at TEXT,
  created_at TEXT NOT NULL,
  updated_at TEXT NOT NULL,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS links (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  label TEXT NOT NULL,
  url TEXT NOT NULL,
  position INTEGER NOT NULL DEFAULT 0,
  area TEXT NOT NULL DEFAULT "quick_links" -- quick_links|footer|social
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS polls (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  question TEXT NOT NULL,
  created_at TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS poll_options (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  poll_id INTEGER NOT NULL,
  label TEXT NOT NULL,
  votes INTEGER NOT NULL DEFAULT 0,
  FOREIGN KEY (poll_id) REFERENCES polls(id) ON DELETE CASCADE
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS banners (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  area TEXT NOT NULL, -- top_strip|middle_strip|footer_strip etc
  image TEXT,
  link TEXT,
  position INTEGER NOT NULL DEFAULT 0
)');

// Seed admin
$exists = $pdo->query('SELECT COUNT(*) as c FROM users')->fetch()['c'] ?? 0;
if ((int)$exists === 0) {
    $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, created_at) VALUES (?,?,?)');
    $stmt->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), db_now()]);
}

// Seed core sections (keys match layout areas)
$sections = [
    ['top_scroller', 'Text Scrolling Strip', 1],
    ['banner_main', 'Banner Image', 2],
    ['left_boxes', 'Left Boxes', 3],
    ['right_boxes', 'Right Boxes', 4],
    ['quick_links', 'Quick Links', 5],
    ['polls', 'Polls', 6],
    ['mudde', 'Mudde', 7],
    ['highlight', 'Highlight', 8],
    ['social_media', 'Social Media', 9],
    ['movements', 'Movements', 10],
    ['janta_ka_rukh', 'Janta Ka Rukh', 11],
    ['sangh_sandesh', 'Sangh Sandesh', 12],
    ['social_works', 'Social Works', 13],
    ['yatraye', 'Yatraye', 14],
    ['cartoons', 'Cartoons Corner', 15],
    ['our_projects', 'Our Other Projects', 16],
    ['our_movements', 'Our Movements', 17],
    ['our_supporters', 'Our Supporters', 18],
];

$stmt = $pdo->prepare('INSERT OR IGNORE INTO sections (key, title, position) VALUES (?,?,?)');
foreach ($sections as $s) {
    $stmt->execute([$s[0], $s[1], $s[2]]);
}

$pdo->commit();

echo "Database initialized. Default admin: admin / admin123\n";

