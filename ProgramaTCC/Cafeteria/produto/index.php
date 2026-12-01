<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../../sql/conecta.php';
header('Content-Type: text/html; charset=UTF-8');

if (empty($_SESSION['category_csrf'])) {
    $_SESSION['category_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['category_csrf'];
$categories = $conn->query(
    'SELECT c.id, c.nome, c.ordem, c.formato_exibicao, c.ativo, COUNT(p.id) AS produtos
     FROM categorias c
     LEFT JOIN produtos p ON p.categoria_id = c.id
     GROUP BY c.id, c.nome, c.ordem, c.formato_exibicao, c.ativo
     ORDER BY c.ordem ASC, c.id ASC'
)->fetchAll(PDO::FETCH_ASSOC);
$rows = $conn->query(
    'SELECT p.*, c.nome AS categoria_nome
     FROM produtos p
     LEFT JOIN categorias c ON c.id = p.categoria_id
     ORDER BY p.id DESC'
)->fetchAll(PDO::FETCH_ASSOC);
$formats = [
    'grid_3' => 'Grade: 3 colunas',
    'grid_4' => 'Grade: 4 colunas',
    'lista_horizontal' => 'Lista horizontal',
    'destaque' => 'Destaque',
];
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Produtos e Categorias | Prime Coffee</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../../css/cardapio-categorias.css">
  <link rel="stylesheet" href="../../css/page_animation.css">
  <link rel="stylesheet" href="../../css/employee_product_links.css">
  <link rel="stylesheet" href="../../css/prime-coffee-internal.css">
  <link rel="stylesheet" href="../../css/prime-coffee-layout.css">
</head>
<body class="prime-admin" style="padding-top:85px">
<?php
$navPath = $_SERVER['DOCUMENT_ROOT'] . '/ProgramaTCC/Cafeteria/Funcionarios/DIR_HOME/UL_GRAFICO.php';
include_once file_exists($navPath) ? $navPath : __DIR__ . '/../Funcionarios/DIR_HOME/UL_GRAFICO.php';
?>
<main class="container py-4 prime-admin__main">
  <section class="categorias-admin" aria-labelledby="categorias-heading">
    <div class="categorias-admin__header mb-3">
      <div>
        <h1 id="categorias-heading" class="prime-admin__title" style="color: #2b1810;">Categorias do cardápio</h1>
        <p class="mb-0 text-secondary prime-admin__subtitle" style="color: #fff;">Gerencie as seções, o formato dos cards e a ordem de exibição.</p>
      </div>
      <button type="button" class="btn btn-warning prime-action-button" id="new-category">＋ Nova categoria</button>
    </div>

    <?php foreach ($categories as $index => $category): ?>
      <div class="categoria-admin__row">
        <div>
          <span class="categoria-admin__name"><?= htmlspecialchars($category['nome'], ENT_QUOTES, 'UTF-8') ?></span>
          <div class="prime-admin__category-meta">
            <span class="prime-admin__order-badge">Ordem <?= (int) $category['ordem'] ?></span>
            <span class="prime-admin__count-badge"><?= (int) $category['produtos'] ?> produtos</span>
          </div>
        </div>
        <div class="categoria-admin__actions">
          <span class="formato-badge"><?= htmlspecialchars($formats[$category['formato_exibicao']], ENT_QUOTES, 'UTF-8') ?></span>
          <span class="categoria-status <?= $category['ativo'] ? '' : 'categoria-status--inativa' ?>">
            <?= $category['ativo'] ? 'Ativa' : 'Inativa' ?>
          </span>
          <button type="button" class="categoria-admin__arrow" aria-label="Mover para cima" data-move="up" data-id="<?= (int) $category['id'] ?>" <?= $index === 0 ? 'disabled' : '' ?>>↑</button>
          <button type="button" class="categoria-admin__arrow" aria-label="Mover para baixo" data-move="down" data-id="<?= (int) $category['id'] ?>" <?= $index === count($categories) - 1 ? 'disabled' : '' ?>>↓</button>
          <button type="button" class="btn btn-sm btn-outline-primary" data-edit-category
            data-id="<?= (int) $category['id'] ?>"
            data-name="<?= htmlspecialchars($category['nome'], ENT_QUOTES, 'UTF-8') ?>"
            data-order="<?= (int) $category['ordem'] ?>"
            data-format="<?= htmlspecialchars($category['formato_exibicao'], ENT_QUOTES, 'UTF-8') ?>"
            data-active="<?= (int) $category['ativo'] ?>">Editar</button>
          <button type="button" class="btn btn-sm btn-outline-danger" data-delete-category data-id="<?= (int) $category['id'] ?>">Excluir</button>
        </div>
      </div>
    <?php endforeach; ?>
  </section>

  <header class="prime-admin__products-heading">
    <h2 class="h3 mb-0 prime-admin__products-title">Produtos cadastrados</h2>
    <a class="btn btn-warning px-4" href="create.php">＋ Novo Produto</a>
  </header>
  <div class="table-responsive prime-admin__table-wrap">
    <table class="table table-hover align-middle bg-white prime-admin__table">
      <thead class="table-dark">
        <tr><th>ID</th><th>Nome</th><th>Categoria</th><th>Estoque</th><th>Preço</th><th>Promoção</th><th class="text-center">Ações</th></tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $product): ?>
        <tr>
          <td>#<?= (int) $product['id'] ?></td>
          <td><?= htmlspecialchars($product['nome'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($product['categoria_nome'] ?? 'Sem categoria', ENT_QUOTES, 'UTF-8') ?></td>
          <td>
            <?php if ($product['estoque'] === null): ?>
              <span class="stock-badge stock-badge--unlimited">Indefinido</span>
            <?php else: ?>
              <span class="stock-badge <?= (int) $product['estoque'] === 0 ? 'stock-badge--empty' : ((int) $product['estoque'] <= 5 ? 'stock-badge--low' : 'stock-badge--available') ?>">
                <?= (int) $product['estoque'] ?> un.
              </span>
            <?php endif; ?>
          </td>
          <td>R$ <?= number_format((float) $product['preco_normal'], 2, ',', '.') ?></td>
          <td><?= $product['status_promocao'] ? 'Sim' : 'Não' ?></td>
          <td class="text-center text-nowrap">
            <a class="btn btn-sm btn-primary" href="edit.php?id=<?= (int) $product['id'] ?>">Editar</a>
            <button class="btn btn-sm btn-outline-danger" type="button" onclick="deleteProduct(<?= (int) $product['id'] ?>)">Excluir</button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>

<dialog class="categoria-modal" id="category-dialog">
  <form class="categoria-modal__body" id="category-form">
    <h2 class="h4 mb-0" id="category-dialog-title">Nova categoria</h2>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="">
    <label>Nome
      <input type="text" name="nome" maxlength="100" required>
    </label>
    <label>Ordem de exibição
      <input type="number" name="ordem" min="0" step="1" value="<?= count($categories) + 1 ?>" required>
    </label>
    <label>Formato visual
      <select name="formato_exibicao" required>
        <?php foreach ($formats as $value => $label): ?>
          <option value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="d-flex align-items-center gap-2">
      <input type="checkbox" name="ativo" value="1" checked style="width:auto"> Categoria ativa
    </label>
    <div class="categoria-modal__footer">
      <button type="button" class="btn btn-light" id="cancel-category">Cancelar</button>
      <button type="submit" class="btn btn-warning">Salvar categoria</button>
    </div>
  </form>
</dialog>

<div class="my-5"></div>
<?php require_once __DIR__ . '/../Funcionarios/DIR_HOME/Rodape.php'; ?>
<script>
const categoryDialog = document.getElementById('category-dialog');
const categoryForm = document.getElementById('category-form');
const categoryToken = <?= json_encode($csrfToken) ?>;

function openCategoryEditor(values) {
  categoryForm.reset();
  categoryForm.elements.id.value = values.id || '';
  categoryForm.elements.nome.value = values.name || '';
  categoryForm.elements.ordem.value = values.order !== undefined
    ? values.order
    : document.querySelectorAll('.categoria-admin__row').length + 1;
  categoryForm.elements.formato_exibicao.value = values.format || 'grid_3';
  categoryForm.elements.ativo.checked = values.active !== false;
  document.getElementById('category-dialog-title').textContent = values.id ? 'Editar categoria' : 'Nova categoria';
  categoryDialog.showModal();
}

async function categoryRequest(data) {
  data.set('csrf_token', categoryToken);
  const response = await fetch('category_action.php', { method: 'POST', body: data });
  const result = await response.json();
  if (!response.ok || !result.ok) throw new Error(result.error || 'Não foi possível concluir a operação.');
}

document.getElementById('new-category').addEventListener('click', () => openCategoryEditor({}));
document.getElementById('cancel-category').addEventListener('click', () => categoryDialog.close());

categoryForm.addEventListener('submit', async (event) => {
  event.preventDefault();
  try {
    await categoryRequest(new FormData(categoryForm));
    location.reload();
  } catch (error) {
    alert(error.message);
  }
});

document.querySelectorAll('[data-edit-category]').forEach((button) => {
  button.addEventListener('click', () => openCategoryEditor({
    id: button.dataset.id,
    name: button.dataset.name,
    order: button.dataset.order,
    format: button.dataset.format,
    active: button.dataset.active === '1'
  }));
});

document.querySelectorAll('[data-move]').forEach((button) => {
  button.addEventListener('click', async () => {
    const data = new FormData();
    data.append('action', 'move');
    data.append('id', button.dataset.id);
    data.append('direction', button.dataset.move);
    try {
      await categoryRequest(data);
      location.reload();
    } catch (error) {
      alert(error.message);
    }
  });
});

document.querySelectorAll('[data-delete-category]').forEach((button) => {
  button.addEventListener('click', async () => {
    if (!confirm('Excluir esta categoria?')) return;
    const data = new FormData();
    data.append('action', 'delete');
    data.append('id', button.dataset.id);
    try {
      await categoryRequest(data);
      location.reload();
    } catch (error) {
      alert(error.message);
    }
  });
});

async function deleteProduct(id) {
  if (!confirm('Tem certeza que deseja excluir este produto?')) return;
  const response = await fetch('delete.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'id=' + encodeURIComponent(id)
  });
  if (!response.ok) {
    alert('Não foi possível excluir o produto.');
    return;
  }
  location.reload();
}
</script>
</body>
</html>
