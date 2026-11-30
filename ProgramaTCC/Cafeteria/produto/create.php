<?php
// form simples aponta para save.php
require_once __DIR__ . '/../../sql/conecta.php';
$categories = $conn->query('SELECT id, nome FROM categorias WHERE ativo = 1 ORDER BY ordem ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Novo Produto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --color-primary: rgb(143, 93, 32);
      --color-primary-hover: rgb(120, 74, 25);
      --color-dark: rgb(74, 38, 12);
      --color-accent: rgb(242, 171, 59);
      --color-light-bg: #725025;  
    }

    body {
      background-color: rgb(74, 38, 12);
      color: var(--color-dark);
      font-family: Arial, sans-serif;
    }

    .card-form {
      background-color: #ffffff;
      border: none;
      border-radius: 22px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      margin: 40px;
    }

    .card-header-custom {
      background-color: var(--color-dark);
      color: white;
      border-radius: 12px 12px 0 0 !important;
      font-weight: 600;
    }

    .btn-save {
      background-color: var(--color-primary);
      color: white;
      font-weight: 600;
      border: none;
    }
    .btn-save:hover {
      background-color: var(--color-primary-hover);
      color: white;
    }

    
  </style>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
</head>
<body>
<?php include_once __DIR__ . '/../Funcionarios/DIR_HOME/UL_GRAFICO.php'; ?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card card-form">
        <div class="card-header card-header-custom py-3 text-center">
          <h4 class="mb-0">☕ Cadastrar Novo Produto</h4>
        </div>
        <div class="card-body p-4">
          <form action="save.php" method="post" enctype="multipart/form-data">
            <?php include 'form_fields.php'; ?>
            
            <div class="d-flex justify-content-end gap-2 mt-4">
              <a href="index.php" class="btn btn-light px-4">Cancelar</a>
              <button class="btn btn-save px-5">Salvar Produto</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

    <!-- ==================== RODAPÉ ==================== -->
    <?php require_once __DIR__ . '/../Funcionarios/DIR_HOME/Rodape.php'; ?>
</body>
</html>