<?php
session_start();

// Destruir toda a Login do usuário
session_destroy();

// Redirecionar para a página de login
header("Location: ../public/index.php");
exit;
?>
