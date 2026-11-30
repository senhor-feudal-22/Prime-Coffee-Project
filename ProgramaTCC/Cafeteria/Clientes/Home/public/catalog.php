<?php
session_start();
require_once __DIR__ . '/../../../../sql/conecta.php';
$stmt = $conn->query("SELECT * FROM produtos ORDER BY criado_em DESC");
$produtos = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Catálogo - Cafeteria</title>
  <link rel="stylesheet" href="autofill.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/ProgramaTCC/css/estilo.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/estilo.css') ?>">
  <link rel="stylesheet" href="/ProgramaTCC/css/palette_overrides.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/palette_overrides.css') ?>">
  <style>.card-img-top{height:200px;object-fit:cover}</style>
    <link rel="stylesheet" href="/ProgramaTCC/css/page_animation.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/css/page_animation.css') ?>">
</head>
<body class="pagina">
<?php include_once __DIR__ . '/../Cabecalho&UL/UL.php'; ?>

<div class="container">
  <div class="row g-4">
    <?php foreach($produtos as $p): 
      $onSale = (bool)$p['status_promocao'] && $p['preco_promocional']>0;
      $price = $onSale ? $p['preco_promocional'] : $p['preco_normal'];
      $discount = $onSale ? round(100 - ($p['preco_promocional'] / $p['preco_normal']*100)) : 0;
      $stock = $p['estoque'] === null ? null : max(0, (int) $p['estoque']);
    ?>
      <div class="col-sm-6 col-md-4">
        <div class="card h-100">
          <?php
                $img = 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=800&q=60';
                if (!empty($p['imagem_url']) && file_exists(__DIR__ . '/../' . $p['imagem_url'])) {
                    $img = '../' . ltrim($p['imagem_url'], '/\\');
                }
            ?>
            <img src="<?=htmlspecialchars($img)?>" class="card-img-top" alt="">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?=htmlspecialchars($p['nome'])?></h5>
            <p class="mb-1 text-muted small">
              Marca: <?=htmlspecialchars($p['marca']?:'-')?> • Modelo: <?=htmlspecialchars($p['modelo']?:'-')?>
            </p>
            <p class="mb-1 small">Cor: <?=htmlspecialchars($p['cor']?:'-')?> • Capacidade: <?=htmlspecialchars($p['capacidade']?:'-')?></p>
            <p class="mb-2 small <?= $stock === null || $stock > 0 ? 'text-success' : 'text-danger' ?>">
              <?= $stock === null ? 'Disponível · Preparado na hora' : ($stock > 0 ? 'Disponível: ' . $stock . ' un.' : 'Produto esgotado') ?>
            </p>
            <p class="mt-2 mb-3 text-truncate"><?=htmlspecialchars($p['descricao']?:'')?></p>

            <?php if($onSale): ?>
              <div class="mb-2">
                <span class="text-muted text-decoration-line-through">R$ <?=number_format($p['preco_normal'],2,',','.')?></span>
                <span class="fs-5 fw-bold ms-2 text-danger">R$ <?=number_format($p['preco_promocional'],2,',','.')?></span>
                <span class="badge bg-warning text-dark ms-2">-<?=$discount?>% OFF</span>
              </div>
            <?php else: ?>
              <div class="mb-2">
                <span class="fs-5 fw-bold">R$ <?=number_format($p['preco_normal'],2,',','.')?></span>
              </div>
            <?php endif; ?>

            <div class="mt-auto">
              <form method="post" action="../../Processos/add_to_cart.php" class="d-flex gap-2" onsubmit="return addToCartAjax(event, <?= (int)$p['id'] ?>)">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <input type="number" id="qty-<?= (int)$p['id'] ?>" name="qty" value="1" min="1" <?= $stock !== null ? 'max="' . $stock . '"' : '' ?> step="1" inputmode="numeric" class="form-control form-control-sm" style="width:80px" <?= $stock === 0 ? 'disabled' : '' ?>>
                <button class="btn btn-primary btn-sm" <?= $stock === 0 ? 'disabled' : '' ?>>Adicionar ao Carrinho</button>
              </form>
                            </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include_once __DIR__ . '/../Cabecalho&UL/Rodape.php'; ?>

  <script>
  async function addToCartAjax(e, id){
    e.preventDefault();
    const qty = parseInt(document.getElementById('qty-'+id).value) || 1;
    const form = new FormData(); form.append('id', id); form.append('qty', qty);
    const res = await fetch('../../Processos/add_to_cart_ajax.php', { method:'POST', body: form });
    const data = await res.json();
    if(data.ok){
      alert('Adicionado ao carrinho');
      location.reload();
    } else alert('Erro');
    return false;
  }
  </script>
  </body>
  </html>
