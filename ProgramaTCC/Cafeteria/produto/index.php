<?php
require_once __DIR__ . '/../../sql/conecta.php';
$stmt = $conn->query("SELECT * FROM produtos ORDER BY id DESC");
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Produtos | Prime Coffee</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --color-primary: rgb(143, 93, 32);       /* Marrom Principal */
      --color-primary-hover: rgb(120, 74, 25);/* Marrom Escuro Escurecido */
      --color-dark: rgb(255, 255, 255);         /* Café Profundo */
      --color-accent: rgb(242, 171, 59);      /* Laranja Caramelo Vivo */
      --color-accent-hover: rgb(216, 149, 52);/* Laranja Caramelo Médio */
      --color-light-bg: #603813;                /* Fundo padrão da cafeteria */
    }

    body {
      background-color: rgb(74, 38, 12);
      color: var(--color-dark);
      font-family: Arial, sans-serif;
      padding-top: 85px; /* Espaço para a navbar fixa */
    }


    .page-title {
      color: #FFFFFF;
      font-weight: 700;
      border-bottom: 3px solid var(--color-accent);
      padding-bottom: 5px;
    }

    /* Botão customizado para Novo Produto */
    .btn-custom-success {
      background-color: var(--color-accent);
      color: #1F2937;
      font-weight: 600;
      border: none;
    }
    .btn-custom-success:hover {
      background-color: var(--color-accent-hover);
      color: #1F2937;
    }

    /* Botão customizado para Editar */
    .btn-custom-primary {
      background-color: var(--color-primary);
      color: white;
      border: none;
    }
    .btn-custom-primary:hover {
      background-color: var(--color-primary-hover);
      color: white;
    }

    .table {
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 6px rgba(0,0,0,0.05);
      background-color: #ffffff;
      color: #1F2937;
    }

    .table thead {
      background-color: #4E3113;
      color: white;
    }

    .table th {
      border: none !important;
    }

    .badge-promo {
      background-color: var(--color-accent);
      color: #1F2937;
      font-weight: 600;
    }
  </style>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
    <link rel="stylesheet" href="/ProgramaTCC/css/employee_product_links.css">
    <link rel="stylesheet" href="/ProgramaTCC/css/prime-coffee-internal.css">
</head>
<body>

<!-- Cabeçalho fixo unificado com caminho absoluto seguro -->
<?php 
$navPath = $_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/Cafeteria/Funcionarios/DIR_HOME/UL_GRAFICO.php';
if (file_exists($navPath)) {
    include_once($navPath);
} else {
    // Fallback relativo caso o DocumentRoot varie
    include_once(__DIR__ . '/../Funcionarios/DIR_HOME/UL_GRAFICO.php');
}
?>


<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title">Produtos Cadastrados</h3>
    <a class="btn btn-custom-success px-4 py-2" href="create.php">＋ Novo Produto</a>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle m-0">
      <thead>
        <tr>
          <th class="py-3 px-4">ID</th>
          <th class="py-3">Nome</th>
          <th class="py-3">Estoque</th>
          <th class="py-3">Preço</th>
          <th class="py-3">Promo?</th>
          <th class="py-3">Preço Promo</th>
          <th class="py-3 text-center">Ações</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td class="fw-bold px-4 text-muted">#<?=$r['id']?></td>
          <td class="fw-semibold"><?=htmlspecialchars($r['nome'])?></td>
          <td>
            <span class="badge <?= (int)$r['estoque'] === 0 ? 'bg-danger' : ((int)$r['estoque'] <= 5 ? 'bg-warning text-dark' : 'bg-success') ?>">
              <?= (int)$r['estoque'] ?> un.
            </span>
          </td>
          <td>R$ <?=number_format($r['preco_normal'],2,',','.')?></td>
          <td>
            <?php if($r['status_promocao']): ?>
              <span class="badge badge-promo rounded-pill px-3 py-2">Sim</span>
            <?php else: ?>
              <span class="badge bg-secondary rounded-pill px-3 py-2">Não</span>
            <?php endif; ?>
          </td>
          <td>R$ <?=number_format($r['preco_promocional'],2,',','.')?></td>
          <td class="text-center">
            <a class="btn btn-custom-primary btn-sm me-2 px-3" href="edit.php?id=<?=$r['id']?>">Editar</a>
            <button class="btn btn-outline-danger btn-sm px-3" onclick="del(<?=$r['id']?>)">Excluir</button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

    <!-- ==================== RODAPÉ ==================== -->
     <div style="margin: 40px;"></div>
    <?php require_once __DIR__ . '/../Funcionarios/DIR_HOME/Rodape.php'; ?>

<script>
function del(id){
  if(confirm('Tem certeza que deseja excluir este produto?')){
    fetch('delete.php', {
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:'id='+encodeURIComponent(id)
    }).then(r=>r.text()).then(()=>location.reload());
  }
}
</script>
</body>
</html>