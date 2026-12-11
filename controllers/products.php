<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../models/Product.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Use POST.'); }
if (!isset($_POST['token']) || !is_string($_POST['token']) || !hash_equals($_SESSION['token'] ?? '', $_POST['token'])) { http_response_code(403); exit('Invalid form token.'); }
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(422); exit('Invalid product.'); }
try {
    if (($_POST['action'] ?? '') === 'delete') { deleteProduct($id); }
    elseif (($_POST['action'] ?? '') === 'update' && $quantity !== false && $quantity !== null && $quantity >= 0 && $quantity <= 10000) { updateProduct($id, $quantity); }
    else { http_response_code(422); exit('Invalid action or quantity.'); }
    header('Location: ../views/products.php', true, 303);
} catch (PDOException $e) { http_response_code(503); echo 'Database unavailable. Check the setup instructions.'; }
