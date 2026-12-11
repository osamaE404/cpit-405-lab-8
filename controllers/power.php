<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
declare(strict_types=1);
require_once __DIR__ . '/../models/power.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); echo json_encode(['error' => 'Use POST.']); exit; }
$base = filter_input(INPUT_POST, 'base', FILTER_VALIDATE_FLOAT);
$exponent = filter_input(INPUT_POST, 'exponent', FILTER_VALIDATE_INT);
if ($base === false || $base === null || $exponent === false || $exponent === null || abs($exponent) > 10000) { http_response_code(422); echo json_encode(['error' => 'Enter a finite base and an integer exponent between -10000 and 10000.']); exit; }
try { echo json_encode(['result' => power($base, $exponent)], JSON_THROW_ON_ERROR); } catch (InvalidArgumentException $e) { http_response_code(422); echo json_encode(['error' => $e->getMessage()]); }
