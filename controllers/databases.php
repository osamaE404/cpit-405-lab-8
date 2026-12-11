<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
declare(strict_types=1);
require_once __DIR__ . '/../models/Database.php';
header('Content-Type: application/json; charset=utf-8');
try { echo json_encode(['databases' => databaseNames()], JSON_THROW_ON_ERROR); } catch (PDOException $e) { http_response_code(503); echo json_encode(['error' => 'Cannot connect to MariaDB. Check the database setup and DB_* environment variables.']); }
