<?php
declare(strict_types=1);

function recordAuditEvent(
    PDO $pdo,
    string $action,
    string $summary,
    ?string $entityType = null,
    ?int $entityId = null,
    ?int $sellerId = null,
    ?array $actor = null
): void {
    $actor = $actor ?? currentUser();
    if ($actor === null) {
        throw new LogicException('An authenticated actor is required to record this audit event.');
    }

    $environment = getenv('APP_ENV');
    $environment = $environment === false ? null : trim($environment);
    if ($environment === '') {
        $environment = null;
    }
    if ($environment !== null && mb_strlen($environment) > 100) {
        throw new InvalidArgumentException('APP_ENV must be 100 characters or fewer.');
    }

    $actorSellerId = $sellerId ?? ($actor['role'] === 'seller'
        ? (int) $actor['id']
        : (isset($actor['seller_id']) ? (int) $actor['seller_id'] : null));
    $statement = $pdo->prepare(
        'INSERT INTO audit_logs (seller_id, actor_user_id, actor_name, actor_role, environment, action, entity_type, entity_id, summary)
         VALUES (:seller_id, :actor_user_id, :actor_name, :actor_role, :environment, :action, :entity_type, :entity_id, :summary)'
    );
    $statement->execute([
        'seller_id' => $actorSellerId,
        'actor_user_id' => $actor['id'] ?? null,
        'actor_name' => (string) ($actor['display_name'] ?? $actor['name'] ?? 'Unknown user'),
        'actor_role' => (string) ($actor['role'] ?? 'unknown'),
        'environment' => $environment,
        'action' => $action,
        'entity_type' => $entityType,
        'entity_id' => $entityId,
        'summary' => $summary,
    ]);
}

function getSellerAuditLogCount(PDO $pdo, int $sellerId): int
{
    $statement = $pdo->prepare('SELECT COUNT(*) FROM audit_logs WHERE seller_id = :seller_id');
    $statement->execute(['seller_id' => $sellerId]);
    return (int) $statement->fetchColumn();
}

function getSellerAuditLogs(PDO $pdo, int $sellerId, int $limit, int $offset): array
{
    $statement = $pdo->prepare(
        'SELECT audit_log.actor_name, audit_log.actor_role, audit_log.environment, audit_log.action, audit_log.entity_type,
                audit_log.entity_id, audit_log.summary, audit_log.created_at,
                card.buyer_id AS related_buyer_id, buyer.buyer_code AS related_buyer_code
         FROM audit_logs audit_log
         LEFT JOIN device_cards card
            ON audit_log.entity_type = "device  _card" AND audit_log.entity_id = card.id
         LEFT JOIN users buyer ON buyer.id = card.buyer_id AND buyer.role = "buyer"
         WHERE audit_log.seller_id = :seller_id
         ORDER BY audit_log.created_at DESC, audit_log.id DESC
         LIMIT :limit OFFSET :offset'
    );
    $statement->bindValue(':seller_id', $sellerId, PDO::PARAM_INT);
    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
    $statement->execute();
    return $statement->fetchAll();
}
