<?php
require_once __DIR__ . '/../../../sql/conecta.php';

if(!empty($_GET['id_funcionario'])){
    $id_funcionario = $_GET['id_funcionario'];
    $sql = "DELETE FROM funcionarios WHERE id_funcionario=:id_funcionario";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_funcionario', $id_funcionario);
    $stmt->execute();
    header('Location: listar_funcionario.php');
}
?>