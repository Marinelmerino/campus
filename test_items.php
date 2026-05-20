<?php
require 'config/db.php';

$stmt = $pdo->prepare('INSERT INTO items (user_id, type, name, description, category, location)
    VALUES (?, ?, ?, ?, ?, ?)');
$stmt->execute([1, 'lost', 'Black Umbrella', 'Lost near the library', 'Accessories', 'Library']);

echo 'Item inserted! ID: ' . $pdo->lastInsertId();