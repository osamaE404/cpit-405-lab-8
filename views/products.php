<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(32));
require_once __DIR__ . '/../models/Product.php';
$items = []; $error = '';
try { $items = products(); } catch (PDOException $e) { $error = 'Database unavailable. Follow the MariaDB setup in README.md.'; }
function escape(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Auto parts catalog</title><link rel="stylesheet" href="../style.css"></head><body><main><a href="../index.php">Lab 8</a><h1>Auto parts catalog</h1><p><?= escape($error) ?></p><div class="scroll"><table><thead><tr><th>Part</th><th>Price (SAR)</th><th>Stock</th><th>Actions</th></tr></thead><tbody><?php foreach ($items as $item): ?><tr><td><?= escape($item['name']) ?></td><td><?= escape((string)$item['price']) ?></td><td><?= (int)$item['quantity'] ?></td><td><form action="../controllers/products.php" method="post"><input type="hidden" name="token" value="<?= escape($_SESSION['token']) ?>"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><label>Quantity <input type="number" name="quantity" min="0" max="10000" value="<?= (int)$item['quantity'] ?>" required></label><button name="action" value="update">Update</button> <button name="action" value="delete">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div><p>Updates and deletions affect only the local practice database. Restore the SQL seed to reset it.</p></main></body></html>
