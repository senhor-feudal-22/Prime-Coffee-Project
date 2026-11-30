<?php
    session_start();
    require_once __DIR__ . '/../../../sql/conecta.php';
    
    if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
        header("Location: HomeFuncionario.php");
        exit;
    }

    $result = [];
    $id_funcionario = filter_input(INPUT_GET, 'ID_FUNCIONARIO', FILTER_VALIDATE_INT);

    if ($id_funcionario !== false && $id_funcionario !== null) {
        $sql = "SELECT * FROM funcionarios WHERE ID_FUNCIONARIO = :ID_FUNCIONARIO";
        $sql = $conn->prepare($sql);
        $sql->bindParam(':ID_FUNCIONARIO', $id_funcionario, PDO::PARAM_INT);
        $sql->execute();
        $result = $sql->fetch(PDO::FETCH_ASSOC);
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Funcionário - Prime Coffee</title>
    <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
<link rel="stylesheet" href="/DIR_HOME/rodape.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/DIR_HOME/rodape.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body class="pagina">

<?php include_once __DIR__ . '/../DIR_HOME/UL_GRAFICO.php'; ?>

    <main class="principal">
    <div class="formulario" 
        style="
        border: 4px double #8f5d20; 
        border-radius: 15px;
        padding: 30px;
        background-color: rgb(255, 255, 255);
        width: 450px;
        margin: 40px auto;
        box-shadow: 0px 10px 20px rgba(0,0,0,0.3);
    ">
        <h2 style="color: #5d3a1a; margin-top: 0;">Editar Funcionário</h2>
        <hr style="border: 1px solid #eee; margin-bottom: 20px;">

        <form action="ESF.php" method="post" style="text-align: left;">

            <!-- CAMPO OCULTO COM O ID DO FUNCIONÁRIO (ESSENCIAL PARA O UPDATE) -->
            <input type="hidden" name="ID_FUNCIONARIO" value="<?php echo htmlspecialchars($result['ID_FUNCIONARIO'] ?? '', ENT_QUOTES); ?>">

            <div style="margin-bottom: 12px;">
                <label style="font-weight: bold; color: #5d3a1a;">Nome:</label><br>
                <input type="text" name="NOME_FUNCIONARIO" value="<?php echo htmlspecialchars($result['NOME_FUNCIONARIO'] ?? '', ENT_QUOTES); ?>"
                style="width: 100%; border: 1px solid #ccc; border-radius: 5px; padding: 5px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label style="font-weight: bold; color: #5d3a1a;">Telefone:</label><br>
                <input type="text" name="TELEFONE_FUNCIONARIO" value="<?php echo htmlspecialchars($result['TELEFONE_FUNCIONARIO'] ?? '', ENT_QUOTES); ?>" 
                style="width: 100%; border: 1px solid #ccc; border-radius: 5px; padding: 5px;">
            </div>
            
            <div style="margin-bottom: 12px;">
                <label style="font-weight: bold; color: #5d3a1a;">Gmail:</label><br>
                <input type="gmail" name="GMAIL_FUNCIONARIO" value="<?php echo htmlspecialchars($result['GMAIL_FUNCIONARIO'] ?? '', ENT_QUOTES); ?>"
                style="width: 100%; border: 1px solid #ccc; border-radius: 5px; padding: 5px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label style="font-weight: bold; color: #5d3a1a;">Senha:</label><br>
                <input type="password" name="SENHA_FUNCIONARIO" value="<?php echo htmlspecialchars($result['SENHA_FUNCIONARIO'] ?? '', ENT_QUOTES); ?>"
                style="width: 100%; border: 1px solid #ccc; border-radius: 5px; padding: 5px;">
            </div>
            
            <div style="margin-bottom: 12px;">
                <label style="font-weight: bold; color: #5d3a1a;">CPF:</label><br>
                <input type="text" name="CPF_FUNCIONARIO" value="<?php echo htmlspecialchars($result['CPF_FUNCIONARIO'] ?? '', ENT_QUOTES); ?>" 
                style="width: 100%; border: 1px solid #ccc; border-radius: 5px; padding: 5px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label style="font-weight: bold; color: #5d3a1a;">Data de Admissão:</label><br>
                <input type="text" name="data_registro" value="<?php echo htmlspecialchars($result['data_registro'] ?? '', ENT_QUOTES); ?>" 
                disabled style="width: 100%; border: 1px solid #ccc; border-radius: 5px; padding: 5px; background-color: #f9f9f9;">
            </div>  

            <div style="margin-bottom: 12px;">
                <label style="font-weight: bold; color: #5d3a1a;">Cargo:</label><br>
                <input type="text" name="CARGO" value="<?php echo htmlspecialchars($result['CARGO'] ?? '', ENT_QUOTES); ?>"
                style="width: 100%; border: 1px solid #ccc; border-radius: 5px; padding: 5px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="font-weight: bold; color: #5d3a1a;">Habilidades e Competências:</label><br>
                <input type="text" name="HEC" value="<?php echo htmlspecialchars($result['HEC'] ?? '', ENT_QUOTES); ?>"
                style="width: 100%; border: 1px solid #ccc; border-radius: 5px; padding: 5px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="font-weight: bold; color: #5d3a1a;">Status:</label><br>
                <input type="text" name="STATUS" value="<?php echo htmlspecialchars($result['STATUS'] ?? '', ENT_QUOTES); ?>"
                style="width: 100%; border: 1px solid #ccc; border-radius: 5px; padding: 5px;">
            </div>
            
            <button type="submit" 
                style="
                width: 100%; 
                padding: 10px; 
                background-color: #2ad878; 
                color: white;
                border: none;
                border-radius: 5px;
                font-weight: bold;
                cursor: pointer;
            ">SALVAR ALTERAÇÕES</button>

            <br><br>    

            <button type="submit" formaction="listar_funcionario.php" formnovalidate
                style="
                width: 100%; 
                padding: 10px; 
                background-color: #cf2626; 
                color: white;
                border: none;
                border-radius: 5px; 
                font-weight: bold;
                cursor: pointer;
            ">VOLTAR</button>
        </form>
    </div>
    </main>

<?php include_once __DIR__ . '/../DIR_HOME/Rodape.php'; ?>

</body>
</html>