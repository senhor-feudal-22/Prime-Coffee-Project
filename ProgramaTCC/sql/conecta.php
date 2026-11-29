<?php

	declare(strict_types=1);

	$conn = new PDO(
	    'mysql:host=localhost;dbname=cafeteria;charset=utf8mb4',
	    'root',
	    '',
	    [
	        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
	        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
	    ]
	);

	$clienteFotoColumn = $conn->query("SHOW COLUMNS FROM clientes LIKE 'foto_perfil'");
	if ($clienteFotoColumn && $clienteFotoColumn->rowCount() === 0) {
	    $conn->exec("ALTER TABLE clientes ADD COLUMN foto_perfil VARCHAR(255) NULL DEFAULT NULL AFTER endereco");
	}

	$pedidoMotivoColumn = $conn->query("SHOW COLUMNS FROM pedidos LIKE 'motivo_cancelamento'");
	if ($pedidoMotivoColumn && $pedidoMotivoColumn->rowCount() === 0) {
	    $conn->exec("ALTER TABLE pedidos ADD COLUMN motivo_cancelamento TEXT NULL AFTER status");
	}

	$pedidoColumns = [
	    'cliente_id' => 'ALTER TABLE pedidos ADD COLUMN cliente_id INT NULL AFTER id',
	    'codigo_rastreio' => 'ALTER TABLE pedidos ADD COLUMN codigo_rastreio VARCHAR(255) NULL',
	    'status_pagamento' => "ALTER TABLE pedidos ADD COLUMN status_pagamento VARCHAR(30) NOT NULL DEFAULT 'na_entrega'",
	    'hyperswitch_payment_id' => 'ALTER TABLE pedidos ADD COLUMN hyperswitch_payment_id VARCHAR(128) NULL',
	];
	foreach ($pedidoColumns as $column => $alterSql) {
	    $columnExists = $conn->prepare('SHOW COLUMNS FROM pedidos LIKE ?');
	    $columnExists->execute([$column]);
	    if ($columnExists->rowCount() === 0) {
	        $conn->exec($alterSql);
	    }
	}

	// Nenhuma migração de confirmação por e-mail nesta versão.

	$formaPagamentoColumn = $conn->query("SHOW COLUMNS FROM pedidos LIKE 'forma_pagamento'");
	$formaPagamentoDefinition = $formaPagamentoColumn ? $formaPagamentoColumn->fetch(PDO::FETCH_ASSOC) : false;
	if ($formaPagamentoDefinition) {
	    $formaPagamentoType = (string) $formaPagamentoDefinition['Type'];
	    if (strpos($formaPagamentoType, "'PIX Manual'") === false) {
	        $conn->exec("ALTER TABLE pedidos MODIFY forma_pagamento ENUM('PIX','Cartão','Dinheiro','Online','PIX Manual') NOT NULL");
	    }
	}

	$conn->exec("UPDATE pedidos SET status_pagamento = 'pendente' WHERE codigo_rastreio IS NULL AND hyperswitch_payment_id IS NULL AND forma_pagamento IN ('PIX', 'Cartão') AND status_pagamento = 'na_entrega'");

	$rastreioIndex = $conn->query("SHOW INDEX FROM pedidos WHERE Key_name = 'uq_pedidos_codigo_rastreio'");
	if ($rastreioIndex && $rastreioIndex->rowCount() === 0) {
	    $conn->exec('ALTER TABLE pedidos ADD UNIQUE INDEX uq_pedidos_codigo_rastreio (codigo_rastreio)');
	}

	$paymentIndex = $conn->query("SHOW INDEX FROM pedidos WHERE Key_name = 'idx_pedidos_hyperswitch_payment'");
	if ($paymentIndex && $paymentIndex->rowCount() === 0) {
	    $conn->exec('ALTER TABLE pedidos ADD INDEX idx_pedidos_hyperswitch_payment (hyperswitch_payment_id)');
	}

	// Índices de token/e-mail/usuário removidos com o fluxo de confirmação por e-mail.

	$conn->exec("CREATE TABLE IF NOT EXISTS primecoffee_secrets (
	    secret_name VARCHAR(80) PRIMARY KEY,
	    secret_value VARCHAR(128) NOT NULL,
	    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
	) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

	$conn->exec("CREATE TABLE IF NOT EXISTS pedido_refundos (
	    refund_id VARCHAR(128) PRIMARY KEY,
	    pedido_id INT UNSIGNED NOT NULL,
	    payment_id VARCHAR(128) NOT NULL,
	    amount BIGINT UNSIGNED NOT NULL,
	    currency CHAR(3) NOT NULL,
	    status VARCHAR(20) NOT NULL,
	    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	    INDEX idx_pedido_refundos_payment (payment_id),
	    INDEX idx_pedido_refundos_pedido (pedido_id)
	) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

	$cancelamentosTable = $conn->query("SHOW TABLES LIKE 'pedido_cancelamentos'");
	if ($cancelamentosTable && $cancelamentosTable->rowCount() === 0) {
	    $conn->exec("CREATE TABLE pedido_cancelamentos (
	        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	        pedido_id INT UNSIGNED NOT NULL,
	        cliente_nome VARCHAR(255) NOT NULL,
	        entregador_nome VARCHAR(255) DEFAULT NULL,
	        motivo TEXT NOT NULL,
	        tipo ENUM('direto','solicitado') NOT NULL DEFAULT 'solicitado',
	        status ENUM('pendente','aprovado','rejeitado') NOT NULL DEFAULT 'pendente',
	        status_anterior VARCHAR(50) NULL,
	        criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	        atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
	        INDEX idx_pedido_cancelamentos_pedido (pedido_id),
	        INDEX idx_pedido_cancelamentos_status (status)
	    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
	}
?>
