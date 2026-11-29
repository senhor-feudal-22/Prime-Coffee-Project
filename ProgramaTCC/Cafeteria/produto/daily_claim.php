<?php
// public/daily_claim.php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../sql/conecta.php';
$pdo = $conn;

// timezone (ajuste se quiser horário local diferente)
$tz = new DateTimeZone('America/Sao_Paulo');
$today = (new DateTimeImmutable('now', $tz))->format('Y-m-d');

// pegar user_id da sessão
if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Usuário não autenticado.']);
    exit;
}
$userId = (int)$_SESSION['user_id'];

// função util de saída JSON consistente
function respond($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// Define rewards rotativos (exemplo)
$REWARDS = [
    ['name' => 'Emote Estrela', 'desc' => 'Emote brilhante exclusivo', 'image' => 'assets/emotes/star.png'],
    ['name' => 'Emote Fénix', 'desc' => 'Renascimento estilizado', 'image' => 'assets/emotes/phoenix.png'],
    ['name' => 'Emote Raio', 'desc' => 'Explosão elétrica', 'image' => 'assets/emotes/bolt.png'],
    ['name' => 'Emote Coração', 'desc' => 'Coração animado', 'image' => 'assets/emotes/heart.png'],
    ['name' => 'Emote Fita', 'desc' => 'Fita comemorativa', 'image' => 'assets/emotes/ribbon.png'],
];

// função para escolher reward do dia (baseada em dia do ano)
function rewardOfTheDay(array $rewards, DateTimeImmutable $dt): array {
    $dayOfYear = (int)$dt->format('z'); // 0-based day of year
    return $rewards[$dayOfYear % count($rewards)];
}

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $action = '';
    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'status';
    } else {
        // For POST, use body param 'action' (from form-encoded)
        $action = $_POST['action'] ?? '';
    }

    if ($action === 'status' || $action === '') {
        // retornar estado atual do user
        $stmt = $pdo->prepare('SELECT streak_count, last_claim_date FROM daily_bonus WHERE user_id = :uid');
        $stmt->execute([':uid' => $userId]);
        $row = $stmt->fetch();

        $streak = $row ? (int)$row['streak_count'] : 0;
        $lastClaim = $row ? $row['last_claim_date'] : null;

        $dtToday = new DateTimeImmutable('now', $tz);
        $reward = rewardOfTheDay($REWARDS, $dtToday);
        // calcular próxima redefinição: midnight next day in tz
        $nextReset = (new DateTimeImmutable('tomorrow', $tz))->setTime(0,0,0)->format('Y-m-d H:i:s');

        $claimed_today = ($lastClaim !== null && $lastClaim === $dtToday->format('Y-m-d'));

        respond([
            'success' => true,
            'streak_count' => $streak,
            'last_claim_date' => $lastClaim,
            'claimed_today' => $claimed_today,
            'next_reset_date' => $nextReset,
            'reward' => $reward
        ]);
    }

    if ($method !== 'POST' || $action !== 'claim') {
        respond(['success' => false, 'message' => 'Ação inválida'], 400);
    }

    // Requisição POST action=claim
    // Usar transação + SELECT FOR UPDATE para evitar race conditions
    $pdo->beginTransaction();

    // lock row
    $stmt = $pdo->prepare('SELECT streak_count, last_claim_date FROM daily_bonus WHERE user_id = :uid FOR UPDATE');
    $stmt->execute([':uid' => $userId]);
    $row = $stmt->fetch();

    $dtToday = new DateTimeImmutable('now', $tz);
    $todayStr = $dtToday->format('Y-m-d');

    if ($row) {
        $lastClaim = $row['last_claim_date']; // string or null
        if ($lastClaim === $todayStr) {
            // já resgatou hoje
            $pdo->commit();
            $reward = rewardOfTheDay($REWARDS, $dtToday);
            respond([
                'success' => false,
                'message' => 'Bônus já resgatado hoje.',
                'streak_count' => (int)$row['streak_count'],
                'last_claim_date' => $lastClaim,
                'claimed_today' => true,
                'reward' => $reward
            ], 409);
        }
        // calcular se sequência continua: lastClaim == yesterday => +1, else reset to 1
        $yesterday = $dtToday->sub(new DateInterval('P1D'))->format('Y-m-d');
        if ($lastClaim === $yesterday) {
            $newStreak = (int)$row['streak_count'] + 1;
        } else {
            $newStreak = 1;
        }

        // atualizar row
        $upd = $pdo->prepare('UPDATE daily_bonus SET streak_count = :streak, last_claim_date = :last, updated_at = NOW() WHERE user_id = :uid');
        $upd->execute([':streak' => $newStreak, ':last' => $todayStr, ':uid' => $userId]);
    } else {
        // inserir novo registro
        $newStreak = 1;
        $ins = $pdo->prepare('INSERT INTO daily_bonus (user_id, streak_count, last_claim_date) VALUES (:uid, :streak, :last)');
        $ins->execute([':uid' => $userId, ':streak' => $newStreak, ':last' => $todayStr]);
    }

    $pdo->commit();

    // reward info
    $reward = rewardOfTheDay($REWARDS, $dtToday);
    $nextReset = (new DateTimeImmutable('tomorrow', $tz))->setTime(0,0,0)->format('Y-m-d H:i:s');

    respond([
        'success' => true,
        'message' => 'Bônus resgatado com sucesso!',
        'streak_count' => $newStreak,
        'last_claim_date' => $todayStr,
        'claimed_today' => true,
        'next_reset_date' => $nextReset,
        'reward' => $reward
    ]);

} catch (PDOException $ex) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('daily_claim.php PDO error: ' . $ex->getMessage());
    respond(['success' => false, 'message' => 'Erro no servidor ao processar pedido.'], 500);
} catch (Throwable $t) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('daily_claim.php error: ' . $t->getMessage());
    respond(['success' => false, 'message' => 'Erro inesperado.'], 500);
}