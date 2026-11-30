<?php
declare(strict_types=1);

function fetch_employee_order_items(PDO $conn, array $orders): array
{
    $orderIds = [];
    foreach ($orders as $order) {
        $orderId = filter_var($order['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($orderId !== false) {
            $orderIds[] = (int) $orderId;
        }
    }

    $orderIds = array_values(array_unique($orderIds));
    if (!$orderIds) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $stmt = $conn->prepare(
        "SELECT ip.ID_PEDIDO AS order_id, ip.ID_PRODUTO AS product_id, p.nome AS product_name,
                p.imagem_url AS image_url,
                ip.QUANTIDADE AS quantity, ip.SUBTOTAL AS subtotal
         FROM ITEM_PEDIDO ip
         LEFT JOIN produtos p ON p.id = ip.ID_PRODUTO
         WHERE ip.ID_PEDIDO IN ($placeholders)
         ORDER BY ip.ID_PEDIDO, ip.ID_ITEM_PEDIDO"
    );
    $stmt->execute($orderIds);

    $itemsByOrder = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $item) {
        $orderId = (int) $item['order_id'];
        $productId = (int) $item['product_id'];
        $quantity = (int) $item['quantity'];
        $subtotal = (float) $item['subtotal'];
        $productName = trim((string) ($item['product_name'] ?? ''));

        $itemsByOrder[$orderId][] = [
            'nome' => $productName !== '' ? $productName : 'Produto #' . $productId,
            'imagem_url' => is_string($item['image_url'] ?? null) ? $item['image_url'] : null,
            'quantidade' => $quantity,
            'preco_unitario' => $quantity > 0 ? $subtotal / $quantity : null,
            'subtotal' => $subtotal,
        ];
    }

    foreach ($orders as $order) {
        $orderId = (int) ($order['id'] ?? 0);
        if ($orderId < 1 || isset($itemsByOrder[$orderId])) {
            continue;
        }

        $storedItems = trim((string) ($order['items'] ?? ''));
        if ($storedItems === '') {
            continue;
        }

        $legacyItems = [];
        $decodedItems = json_decode($storedItems, true);
        if (is_array($decodedItems)) {
            if (isset($decodedItems['nome']) || isset($decodedItems['name'])) {
                $decodedItems = [$decodedItems];
            }
            foreach ($decodedItems as $legacyItem) {
                if (!is_array($legacyItem)) {
                    continue;
                }

                $legacyName = $legacyItem['nome'] ?? $legacyItem['name'] ?? '';
                $name = is_scalar($legacyName) ? trim((string) $legacyName) : '';
                $quantity = filter_var(
                    $legacyItem['qty'] ?? $legacyItem['quantidade'] ?? null,
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                );
                if ($name === '' || $quantity === false) {
                    continue;
                }

                $unitPrice = is_numeric($legacyItem['price'] ?? $legacyItem['preco_unitario'] ?? null)
                    ? (float) ($legacyItem['price'] ?? $legacyItem['preco_unitario'])
                    : null;
                $subtotal = is_numeric($legacyItem['subtotal'] ?? null)
                    ? (float) $legacyItem['subtotal']
                    : ($unitPrice !== null ? $unitPrice * (int) $quantity : null);
                if ($unitPrice === null && $subtotal !== null) {
                    $unitPrice = $subtotal / (int) $quantity;
                }

                $legacyItems[] = [
                    'nome' => $name,
                    'imagem_url' => is_string($legacyItem['imagem_url'] ?? $legacyItem['imagem'] ?? null)
                        ? ($legacyItem['imagem_url'] ?? $legacyItem['imagem'])
                        : null,
                    'quantidade' => (int) $quantity,
                    'preco_unitario' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }
        }

        if (!$legacyItems) {
            foreach (explode(';', $storedItems) as $summaryItem) {
                $summaryItem = trim($summaryItem);
                if ($summaryItem === '') {
                    continue;
                }

                if (preg_match('/^\s*(\d+)\s*x\s*(.*?)\s*$/i', $summaryItem, $matches)) {
                    $quantity = max(1, (int) $matches[1]);
                    $name = trim($matches[2]);
                } else {
                    $quantity = 1;
                    $name = $summaryItem;
                }

                if ($name !== '') {
                    $legacyItems[] = [
                        'nome' => $name,
                        'imagem_url' => null,
                        'quantidade' => $quantity,
                        'preco_unitario' => null,
                        'subtotal' => null,
                    ];
                }
            }
        }

        if ($legacyItems) {
            $itemsByOrder[$orderId] = $legacyItems;
        }
    }

    return $itemsByOrder;
}

function employee_product_image_src(?string $imagePath): string
{
    $fallback = 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=200&q=60';
    $imagePath = trim((string) $imagePath);
    if ($imagePath === '') {
        return $fallback;
    }

    if (preg_match('/^https?:\\/\\//i', $imagePath)) {
        return $imagePath;
    }

    $relativePath = ltrim(str_replace('\\', '/', $imagePath), '/');
    if (preg_match('~(^|/)\\.\\.(/|$)~', $relativePath)) {
        return $fallback;
    }

    $cafeteriaRoot = realpath(__DIR__ . '/../../');
    $localPath = $cafeteriaRoot === false
        ? false
        : realpath($cafeteriaRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath));
    if ($cafeteriaRoot !== false && $localPath !== false
        && strpos($localPath, $cafeteriaRoot . DIRECTORY_SEPARATOR) === 0
        && is_file($localPath)
    ) {
        $scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $cafeteriaPosition = strpos($scriptPath, '/Cafeteria');
        $cafeteriaUrl = $cafeteriaPosition === false
            ? '/ProgramaTCC/Cafeteria'
            : substr($scriptPath, 0, $cafeteriaPosition + strlen('/Cafeteria'));

        return $cafeteriaUrl . '/' . $relativePath;
    }

    return $fallback;
}

function render_employee_order_items(array $items): void
{
    if (!$items) {
        echo '<div class="pedido-itens pedido-itens--empty">Itens do pedido não informados</div>';
        return;
    }

    echo '<div class="pedido-itens"><span class="pedido-itens-titulo">Itens do pedido</span><ul class="pedido-itens-lista">';
    foreach ($items as $item) {
        $productName = (string) ($item['nome'] ?? '');
        $name = htmlspecialchars($productName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $image = htmlspecialchars(
            employee_product_image_src(is_string($item['imagem_url'] ?? null) ? $item['imagem_url'] : null),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
        $quantity = (int) ($item['quantidade'] ?? 0);
        echo '<li><div class="pedido-item-linha"><img class="pedido-item-imagem" src="' . $image . '" alt="Foto de ' . $name . '" loading="lazy" decoding="async"><div class="pedido-item-info"><span class="pedido-item-nome">' . $name . ' × ' . $quantity . '</span>';

        $priceDetails = [];
        if (is_numeric($item['preco_unitario'] ?? null)) {
            $priceDetails[] = 'Unitário: R$ ' . number_format((float) $item['preco_unitario'], 2, ',', '.');
        }
        if (is_numeric($item['subtotal'] ?? null)) {
            $priceDetails[] = 'Subtotal: R$ ' . number_format((float) $item['subtotal'], 2, ',', '.');
        }
        $priceLabel = $priceDetails ? implode(' · ', $priceDetails) : 'Preço indisponível';
        echo '<span class="pedido-item-preco">' . htmlspecialchars($priceLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span></div></div></li>';
    }
    echo '</ul></div>';
}
