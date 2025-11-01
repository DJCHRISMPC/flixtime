<?php
$dbFile = __DIR__ . '/../database.sqlite';
$initNeeded = !file_exists($dbFile);
try { $pdo = new PDO('sqlite:' . $dbFile); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); }
catch (Exception $e) { die('DB error: ' . $e->getMessage()); }
if ($initNeeded) {
  $pdo->exec('CREATE TABLE products (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, description TEXT, price REAL NOT NULL DEFAULT 0, image_url TEXT, active INTEGER NOT NULL DEFAULT 1, created_at TEXT DEFAULT CURRENT_TIMESTAMP);');
  $pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, email TEXT NOT NULL UNIQUE, password_hash TEXT NOT NULL, created_at TEXT DEFAULT CURRENT_TIMESTAMP);');
  $pdo->exec('CREATE TABLE subscriptions (id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER NOT NULL, plan TEXT NOT NULL, status TEXT NOT NULL DEFAULT "vencido", start_date TEXT, end_date TEXT, FOREIGN KEY(user_id) REFERENCES users(id));');
  $stmt = $pdo->prepare('INSERT INTO products (name, description, price, image_url, active) VALUES (?,?,?,?,?)');
  foreach ([
    ["Plano Mensal", "100+ canais, filmes e séries.", 29.90, "https://picsum.photos/seed/mensal/800/450", 1],
    ["Plano Trimestral", "Mesmo conteúdo do mensal, com desconto.", 79.90, "https://picsum.photos/seed/trimestral/800/450", 1],
    ["Plano Semestral", "Mesmo conteúdo, melhor custo-benefício.", 149.90, "https://picsum.photos/seed/semestral/800/450", 1],
  ] as $row) { $stmt->execute($row); }
}
?>