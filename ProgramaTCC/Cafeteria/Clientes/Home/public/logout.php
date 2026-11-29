<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// remove only client-related keys
unset($_SESSION['cliente_id'], $_SESSION['cliente_nome'], $_SESSION['cliente_gmail']);
header('Location: ./index.php'); exit;
?>