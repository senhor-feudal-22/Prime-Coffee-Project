<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../sql/conecta.php';
header('Content-Type: application/json; charset=utf-8');

function categoryResponse(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    categoryResponse(405, ['ok' => false, 'error' => 'Método não permitido.']);
}

if (trim((string) ($_SESSION['cargo'] ?? '')) === '') {
    categoryResponse(401, ['ok' => false, 'error' => 'Entre com uma conta de funcionário para gerenciar categorias.']);
}

$sessionToken = $_SESSION['category_csrf'] ?? '';
$postedToken = $_POST['csrf_token'] ?? '';
if (!is_string($sessionToken) || $sessionToken === '' || !is_string($postedToken)
    || !hash_equals($sessionToken, $postedToken)
) {
    categoryResponse(403, ['ok' => false, 'error' => 'Sessão expirada. Atualize a página.']);
}

$action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
$formats = ['grid_3', 'grid_4', 'lista_horizontal', 'destaque'];

try {
    if ($action === 'save') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $name = is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : '';
        $order = filter_var($_POST['ordem'] ?? null, FILTER_VALIDATE_INT);
        $format = is_string($_POST['formato_exibicao'] ?? null) ? $_POST['formato_exibicao'] : '';
        $active = isset($_POST['ativo']) ? 1 : 0;

        if ($name === '' || preg_match('/^.{1,100}$/us', $name) !== 1
            || $order === false || $order < 0 || !in_array($format, $formats, true)
        ) {
            categoryResponse(422, ['ok' => false, 'error' => 'Informe nome, ordem e formato válidos.']);
        }

        if ($id === false || $id === null) {
            $stmt = $conn->prepare('INSERT INTO categorias (nome, ordem, formato_exibicao, ativo) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $order, $format, $active]);
        } else {
            $stmt = $conn->prepare('UPDATE categorias SET nome = ?, ordem = ?, formato_exibicao = ?, ativo = ? WHERE id = ?');
            $stmt->execute([$name, $order, $format, $active, $id]);
            if ($stmt->rowCount() === 0) {
                $exists = $conn->prepare('SELECT 1 FROM categorias WHERE id = ?');
                $exists->execute([$id]);
                if (!$exists->fetchColumn()) {
                    categoryResponse(404, ['ok' => false, 'error' => 'Categoria não encontrada.']);
                }
            }
        }

        categoryResponse(200, ['ok' => true]);
    }

    if ($action === 'delete') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false || $id === null) {
            categoryResponse(422, ['ok' => false, 'error' => 'Categoria inválida.']);
        }

        $products = $conn->prepare('SELECT COUNT(*) FROM produtos WHERE categoria_id = ?');
        $products->execute([$id]);
        if ((int) $products->fetchColumn() > 0) {
            categoryResponse(409, ['ok' => false, 'error' => 'Mova os produtos para outra categoria antes de excluí-la.']);
        }

        $stmt = $conn->prepare('DELETE FROM categorias WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            categoryResponse(404, ['ok' => false, 'error' => 'Categoria não encontrada.']);
        }

        categoryResponse(200, ['ok' => true]);
    }

    if ($action === 'move') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $direction = is_string($_POST['direction'] ?? null) ? $_POST['direction'] : '';
        if ($id === false || $id === null || !in_array($direction, ['up', 'down'], true)) {
            categoryResponse(422, ['ok' => false, 'error' => 'Ordem ou categoria inválida.']);
        }

        $conn->beginTransaction();
        $categories = $conn->query('SELECT id FROM categorias ORDER BY ordem ASC, id ASC FOR UPDATE')->fetchAll(PDO::FETCH_COLUMN);
        $position = array_search((int) $id, array_map('intval', $categories), true);
        if ($position === false) {
            $conn->rollBack();
            categoryResponse(404, ['ok' => false, 'error' => 'Categoria não encontrada.']);
        }

        $target = $direction === 'up' ? $position - 1 : $position + 1;
        if ($target >= 0 && $target < count($categories)) {
            $movingId = (int) $categories[$position];
            $targetId = (int) $categories[$target];
            $categories[$position] = $targetId;
            $categories[$target] = $movingId;
            $update = $conn->prepare('UPDATE categorias SET ordem = ? WHERE id = ?');
            foreach ($categories as $index => $categoryId) {
                $update->execute([$index + 1, (int) $categoryId]);
            }
        }
        $conn->commit();
        categoryResponse(200, ['ok' => true]);
    }

    categoryResponse(400, ['ok' => false, 'error' => 'Ação inválida.']);
} catch (Throwable $error) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log('Category management error: ' . $error->getMessage());
    categoryResponse(500, ['ok' => false, 'error' => 'Não foi possível concluir a operação.']);
}
