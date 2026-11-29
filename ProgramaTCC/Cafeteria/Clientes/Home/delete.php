<?php
require_once __DIR__ . '/../../../sql/conecta.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    exit;
}

$conn->prepare('DELETE FROM clientes WHERE id = ?')->execute([$id]);
echo 'OK';
