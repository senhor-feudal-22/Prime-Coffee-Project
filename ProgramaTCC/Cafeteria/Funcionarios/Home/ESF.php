<?php
require_once __DIR__ . '/../../../sql/conecta.php';

// ADICIONE ESTAS LINHAS TEMPORARIAMENTE PARA TESTAR:
echo "<pre>";
print_r($_POST);
echo "</pre>";
// exit; // Descomente este exit se quiser parar a execução aqui e ver o que chegou
?>

<?php
require_once __DIR__ . '/../../../sql/conecta.php';

// Captura os dados do POST
$ID_FUNCIONARIO      = $_POST['ID_FUNCIONARIO'] ?? null;
$NOME_FUNCIONARIO    = $_POST['NOME_FUNCIONARIO'] ?? '';
$TELEFONE_FUNCIONARIO = $_POST['TELEFONE_FUNCIONARIO'] ?? '';
$EMAIL_FUNCIONARIO   = $_POST['EMAIL_FUNCIONARIO'] ?? '';
$SENHA_FUNCIONARIO   = $_POST['SENHA_FUNCIONARIO'] ?? '';
$CPF_FUNCIONARIO     = $_POST['CPF_FUNCIONARIO'] ?? '';
$CARGO               = $_POST['CARGO'] ?? '';
$HEC                 = $_POST['HEC'] ?? '';
$STATUS              = $_POST['STATUS'] ?? '';

// Valida se o ID está presente antes de tentar o UPDATE
if (empty($ID_FUNCIONARIO)) {
    die("Erro: ID do funcionário não informado para atualização.");
}

try {
    $sql = "UPDATE FUNCIONARIOS SET 
            NOME_FUNCIONARIO = :nome, 
            TELEFONE_FUNCIONARIO = :telefone, 
            EMAIL_FUNCIONARIO = :email, 
            SENHA_FUNCIONARIO = :senha, 
            CPF_FUNCIONARIO = :cpf, 
            CARGO = :cargo, 
            HEC = :hec,
            STATUS = :status
            WHERE ID_FUNCIONARIO = :id";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':id',       $ID_FUNCIONARIO);
    $stmt->bindParam(':nome',     $NOME_FUNCIONARIO);
    $stmt->bindParam(':telefone', $TELEFONE_FUNCIONARIO); 
    $stmt->bindParam(':email',    $EMAIL_FUNCIONARIO);
    $stmt->bindParam(':senha',    $SENHA_FUNCIONARIO);
    $stmt->bindParam(':cpf',      $CPF_FUNCIONARIO);
    $stmt->bindParam(':cargo',    $CARGO);
    $stmt->bindParam(':hec',      $HEC);
    $stmt->bindParam(':status',   $STATUS);
    
    if ($stmt->execute()) {
        // Redireciona corretamente após o sucesso
        header('Location: listar_funcionario.php');
        exit();
    } else {
        echo "Erro ao atualizar funcionário.";
    }

} catch (PDOException $e) {
    echo "Erro de Banco de Dados: " . $e->getMessage();
} catch (Exception $e) {
    echo "Erro geral: " . $e->getMessage();
}

?>
