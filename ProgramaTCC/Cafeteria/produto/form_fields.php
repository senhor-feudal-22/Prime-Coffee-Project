<style>
  /* Customização pontual e bonita para inputs focados */
  .form-control:focus, .form-check-input:focus {
    border-color: rgb(191, 130, 45) !important;
    box-shadow: 0 0 0 0.25rem rgba(191, 130, 45, 0.25) !important;
  }
  .form-label {
    font-weight: 600;
    color: rgb(96, 56, 19);
  }
  .form-check-input:checked {
    background-color: rgb(143, 93, 32) !important;
    border-color: rgb(143, 93, 32) !important;
  }
input::placeholder, textarea::placeholder {
    color: rgba(255, 255, 255, 0.97);
}
</style>

<div class="mb-3">
  <label class="form-label">Nome do Produto</label>
  <input name="nome" class="form-control" placeholder="Ex: Café Espresso Gourmet" required>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label">Marca</label>
    <input name="marca" class="form-control" placeholder="Ex: Grão Santo">
  </div>
  <div class="col-md-6">
    <label class="form-label">Modelo</label>
    <input name="modelo" class="form-control" placeholder="Ex: Arábica Tipo A">
  </div>
</div>

<div class="mb-3">
  <label class="form-label" for="estoque">Estoque disponível</label>
  <input name="estoque" id="estoque" type="number" min="0" step="1" inputmode="numeric" max="999999999" class="form-control" value="100000">
</div>
<div class="form-check form-switch mb-3">
  <input class="form-check-input" type="checkbox" name="estoque_indefinido" id="estoque_indefinido">
  <label class="form-check-label" for="estoque_indefinido">Quantidade / estoque indefinido</label>
</div>
<div class="mb-3">
  <label class="form-label" for="qnt_bolso">Quantidade de bolso (opcional)</label>
  <input name="qnt_bolso" id="qnt_bolso" type="number" min="0" step="1" class="form-control">
</div>
<div class="mb-3">
  <label class="form-label" for="categoria_id">Categoria</label>
  <select name="categoria_id" id="categoria_id" class="form-select" required>
    <option value="">Selecione uma categoria</option>
    <?php foreach ($categories as $category): ?>
      <option value="<?= (int) $category['id'] ?>"><?= htmlspecialchars($category['nome'], ENT_QUOTES, 'UTF-8') ?></option>
    <?php endforeach; ?>
  </select>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label">Cor / Tonalidade</label>
    <input name="cor" class="form-control" placeholder="Ex: Torra Média">
  </div>
  <div class="col-md-6">
    <label class="form-label">Capacidade / Tamanho</label>
    <input name="capacidade" class="form-control" placeholder="Ex: 250g, 500ml">
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label">Preço Normal (R$)</label>
    <input name="preco_normal" type="number" step="0.01" class="form-control" placeholder="0,00" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Preço Promocional (R$)</label>
    <input name="preco_promocional" type="number" step="0.01" class="form-control" placeholder="0,00">
  </div>
</div>

<div class="form-check form-switch my-4">
  <input class="form-check-input" type="checkbox" name="status_promocao" id="promo" role="switch">
  <label class="form-check-label fw-semibold" for="promo" style="color: rgb(120, 74, 25);">Ativar este item na seção de Ofertas</label>
</div>

<div class="mb-3">
  <label class="form-label">Fotografia do Produto (Imagem)</label>
  <input type="file" name="imagem" class="form-control">
</div>

<div class="mb-2">
  <label class="form-label">Descrição detalhada</label>
  <textarea name="descricao" class="form-control" rows="4" placeholder="Fale um pouco mais sobre os detalhes sensoriais do café ou especificações da máquina..."></textarea>
</div>

<input type="hidden" name="action" value="create">
<script>
const estoqueIndefinido = document.getElementById('estoque_indefinido');
const estoqueInput = document.getElementById('estoque');
estoqueIndefinido.addEventListener('change', () => {
  estoqueInput.disabled = estoqueIndefinido.checked;
  if (estoqueIndefinido.checked) estoqueInput.value = '';
  else if (estoqueInput.value === '') estoqueInput.value = '100000';
});
</script>