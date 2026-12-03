<?php
declare(strict_types=1);

const DEVICE_TYPES = [
    'Smartphone',
    'Laptop',
    'Tablet',
    'Smartwatch',
    'Audio device',
    'Desktop',
    'Camera',
    'Gaming console',
    'Other',
];

function findCardForSeller(PDO $pdo, int $cardId, int $sellerId): ?array
{
    $statement = $pdo->prepare(
        'SELECT dc.id, dc.buyer_id, dc.seller_id, dc.device_type, dc.model, dc.serial_number, dc.purchase_date, dc.created_at,
                buyer.name AS buyer_name, buyer.buyer_code, buyer.email, buyer.customer_type,
                buyer.membership_expires_at,
                seller.name AS seller_name, seller.store_name
         FROM device_cards dc
         INNER JOIN users buyer ON buyer.id = dc.buyer_id AND buyer.role = "buyer"
         INNER JOIN users seller ON seller.id = dc.seller_id AND seller.role = "seller"
         WHERE dc.id = :card_id AND dc.seller_id = :seller_id
         LIMIT 1'
    );
    $statement->execute(['card_id' => $cardId, 'seller_id' => $sellerId]);
    $card = $statement->fetch();
    return $card ?: null;
}

function findCardForBuyer(PDO $pdo, int $cardId, int $buyerId): ?array
{
    $statement = $pdo->prepare(
        'SELECT dc.id, dc.buyer_id, dc.seller_id, dc.device_type, dc.model, dc.serial_number, dc.purchase_date, dc.created_at,
                buyer.name AS buyer_name, buyer.buyer_code, buyer.email, buyer.customer_type,
                buyer.membership_expires_at,
                seller.name AS seller_name, seller.store_name
         FROM device_cards dc
         INNER JOIN users buyer ON buyer.id = dc.buyer_id AND buyer.role = "buyer"
         INNER JOIN users seller ON seller.id = dc.seller_id AND seller.role = "seller"
         WHERE dc.id = :card_id AND dc.buyer_id = :buyer_id
         LIMIT 1'
    );
    $statement->execute(['card_id' => $cardId, 'buyer_id' => $buyerId]);
    $card = $statement->fetch();
    return $card ?: null;
}

function getBuyerCards(PDO $pdo, int $buyerId): array
{
    $statement = $pdo->prepare(
        'SELECT dc.id, dc.device_type, dc.model, dc.serial_number, dc.purchase_date, dc.created_at,
                buyer.customer_type, seller.name AS seller_name, seller.store_name
         FROM device_cards dc
         INNER JOIN users buyer ON buyer.id = dc.buyer_id AND buyer.role = "buyer"
         INNER JOIN users seller ON seller.id = dc.seller_id AND seller.role = "seller"
         WHERE dc.buyer_id = :buyer_id
         ORDER BY dc.created_at DESC, dc.id DESC'
    );
    $statement->execute(['buyer_id' => $buyerId]);
    return $statement->fetchAll();
}

function handleCreateCard(PDO $pdo, array $seller): void
{
    $buyerId = filter_var($_POST['buyer_id'] ?? null, FILTER_VALIDATE_INT);
    $deviceType = trim((string) ($_POST['device_type'] ?? ''));
    $model = trim((string) ($_POST['model'] ?? ''));
    $serial = trim((string) ($_POST['serial_number'] ?? ''));
    $purchaseDate = trim((string) ($_POST['purchase_date'] ?? ''));
    if (!$buyerId || !in_array($deviceType, DEVICE_TYPES, true) ||
        $model === '' || mb_strlen($model) > 120 ||
        $serial === '' || mb_strlen($serial) > 100) {
        setFlash('error', 'Choose a buyer and device type, then enter a device model and serial number within the listed limits.');
        redirect('seller.php?page=buyers');
    }
    if ($purchaseDate !== '') {
        $date = DateTime::createFromFormat('Y-m-d', $purchaseDate);
        if (!$date || $date->format('Y-m-d') !== $purchaseDate) {
            setFlash('error', 'Enter a valid purchase date.');
            redirect('buyer_view.php?id=' . (int) $buyerId);
        }
    } else {
        $purchaseDate = null;
    }

    $buyerCheck = $pdo->prepare(
        'SELECT buyer_code FROM users WHERE id = :buyer_id AND role = "buyer" AND seller_id = :seller_id'
    );
    $buyerCheck->execute(['buyer_id' => $buyerId, 'seller_id' => $seller['id']]);
    $buyer = $buyerCheck->fetch();
    if (!$buyer) {
        setFlash('error', 'That buyer is not managed by your store.');
        redirect('seller.php?page=buyers');
    }

    try {
        $pdo->beginTransaction();
        $statement = $pdo->prepare(
            'INSERT INTO device_cards (buyer_id, seller_id, device_type, model, serial_number, purchase_date)
             VALUES (:buyer_id, :seller_id, :device_type, :model, :serial_number, :purchase_date)'
        );
        $statement->execute([
            'buyer_id' => $buyerId,
            'seller_id' => $seller['id'],
            'device_type' => $deviceType,
            'model' => $model,
            'serial_number' => $serial,
            'purchase_date' => $purchaseDate,
        ]);
        $cardId = (int) $pdo->lastInsertId();
        recordAuditEvent(
            $pdo,
            'card_created',
            'Added a ' . $deviceType . ' card for buyer ID ' . $buyer['buyer_code'] . '.',
            'device_card',
            $cardId
        );
        $pdo->commit();
        setFlash('success', 'Buyer card created.');
        redirect('buyer_view.php?id=' . (int) $buyerId);
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception->getCode() === '23000') {
            setFlash('error', 'That serial number is already registered.');
        } else {
            error_log('Buyer card creation failed: ' . $exception->getMessage());
            setFlash('error', 'The buyer card could not be saved. Check the application log and try again.');
        }
        redirect('buyer_view.php?id=' . (int) $buyerId);
    }
}

function handleUpdateCard(PDO $pdo, array $seller): void
{
    $cardId = filter_var($_POST['card_id'] ?? null, FILTER_VALIDATE_INT);
    $buyerId = filter_var($_POST['buyer_id'] ?? null, FILTER_VALIDATE_INT);
    $deviceType = trim((string) ($_POST['device_type'] ?? ''));
    $model = trim((string) ($_POST['model'] ?? ''));
    $serial = trim((string) ($_POST['serial_number'] ?? ''));
    $purchaseDate = trim((string) ($_POST['purchase_date'] ?? ''));
    if (!$cardId || !$buyerId || !in_array($deviceType, DEVICE_TYPES, true) ||
        $model === '' || mb_strlen($model) > 120 ||
        $serial === '' || mb_strlen($serial) > 100) {
        setFlash('error', 'Choose a buyer and device type, then enter a device model and serial number within the listed limits.');
        redirect('edit.php?id=' . (int) $cardId);
    }
    if ($purchaseDate !== '') {
        $date = DateTime::createFromFormat('Y-m-d', $purchaseDate);
        if (!$date || $date->format('Y-m-d') !== $purchaseDate) {
            setFlash('error', 'Enter a valid purchase date.');
            redirect('edit.php?id=' . (int) $cardId);
        }
    } else {
        $purchaseDate = null;
    }

    $buyerCheck = $pdo->prepare(
        'SELECT buyer_code FROM users WHERE id = :buyer_id AND role = "buyer" AND seller_id = :seller_id'
    );
    $buyerCheck->execute(['buyer_id' => $buyerId, 'seller_id' => $seller['id']]);
    $buyer = $buyerCheck->fetch();
    if (!$buyer || !findCardForSeller($pdo, $cardId, (int) $seller['id'])) {
        setFlash('error', 'That buyer or card is not managed by your store.');
        redirect('seller.php?page=buyers');
    }

    try {
        $pdo->beginTransaction();
        $statement = $pdo->prepare(
            'UPDATE device_cards
             SET buyer_id = :buyer_id, device_type = :device_type, model = :model, serial_number = :serial_number,
                 purchase_date = :purchase_date
             WHERE id = :card_id AND seller_id = :seller_id'
        );
        $statement->execute([
            'buyer_id' => $buyerId,
            'device_type' => $deviceType,
            'model' => $model,
            'serial_number' => $serial,
            'purchase_date' => $purchaseDate,
            'card_id' => $cardId,
            'seller_id' => $seller['id'],
        ]);
        recordAuditEvent(
            $pdo,
            'card_updated',
            'Updated the ' . $deviceType . ' card for buyer ID ' . $buyer['buyer_code'] . '.',
            'device_card',
            (int) $cardId
        );
        $pdo->commit();
        setFlash('success-popup', 'Buyer card updated.');
        redirect('view.php?id=' . $cardId);
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception->getCode() === '23000') {
            setFlash('error', 'That serial number is already registered.');
        } else {
            error_log('Buyer card update failed: ' . $exception->getMessage());
            setFlash('error', 'The buyer card could not be updated. Check the application log and try again.');
        }
        redirect('edit.php?id=' . (int) $cardId);
    }
}

function handleDeleteCard(PDO $pdo, array $seller): void
{
    $cardId = filter_var($_POST['card_id'] ?? null, FILTER_VALIDATE_INT);
    if (!$cardId) {
        setFlash('error', 'Choose a valid buyer card.');
        redirect('seller.php?page=buyers');
    }

    $card = findCardForSeller($pdo, $cardId, (int) $seller['id']);
    if (!$card) {
        setFlash('error', 'That buyer card could not be found in your store.');
        redirect('seller.php?page=buyers');
    }
    $pdo->beginTransaction();
    $statement = $pdo->prepare(
        'DELETE FROM device_cards WHERE id = :card_id AND seller_id = :seller_id'
    );
    $statement->execute(['card_id' => $cardId, 'seller_id' => $seller['id']]);
    if ($statement->rowCount() !== 1) {
        $pdo->rollBack();
        setFlash('error', 'That buyer card could not be found in your store.');
    } else {
        recordAuditEvent(
            $pdo,
            'card_deleted',
            'Deleted the ' . $card['device_type'] . ' card for buyer ID ' . $card['buyer_code'] . '.',
            'device_card',
            (int) $cardId
        );
        $pdo->commit();
        setFlash('success-popup', 'Buyer card deleted.');
    }
    redirect('buyer_view.php?id=' . (int) $card['buyer_id']);
}
