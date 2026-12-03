<?php
declare(strict_types=1);

const CUSTOMER_TYPES = [
    'regular' => 'Regular customer',
    'vip' => 'VIP',
    'premium_vip' => 'Premium VIP',
];

function getSellerBuyers(
    PDO $pdo,
    int $sellerId,
    ?string $deviceType = null,
    string $search = '',
    ?string $customerType = null
): array
{
    $deviceTypeJoin = $deviceType === null ? '' : ' AND dc.device_type = :device_type';
    $deviceTypeWhere = $deviceType === null ? '' : ' AND dc.id IS NOT NULL';
    $customerTypeWhere = $customerType === null ? '' : ' AND u.customer_type = :customer_type';
    $searchWhere = $search === ''
        ? ''
        : ' AND (u.name LIKE :search_name OR u.buyer_code LIKE :search_code OR u.email LIKE :search_email)';
    $statement = $pdo->prepare(
        'SELECT u.id, u.buyer_code, u.name, u.email, u.customer_type, u.created_at,
                COUNT(dc.id) AS card_count
         FROM users u
         LEFT JOIN device_cards dc ON dc.buyer_id = u.id AND dc.seller_id = :card_seller_id' . $deviceTypeJoin . '
         WHERE u.role = "buyer" AND u.seller_id = :buyer_seller_id' . $deviceTypeWhere . $customerTypeWhere . $searchWhere . '
         GROUP BY u.id, u.buyer_code, u.name, u.email, u.customer_type, u.created_at
         ORDER BY u.name'
    );
    $parameters = [
        'card_seller_id' => $sellerId,
        'buyer_seller_id' => $sellerId,
    ];
    if ($deviceType !== null) {
        $parameters['device_type'] = $deviceType;
    }
    if ($customerType !== null) {
        $parameters['customer_type'] = $customerType;
    }
    if ($search !== '') {
        $searchPattern = '%' . $search . '%';
        $parameters['search_name'] = $searchPattern;
        $parameters['search_code'] = $searchPattern;
        $parameters['search_email'] = $searchPattern;
    }
    $statement->execute($parameters);
    return $statement->fetchAll();
}

function findBuyerForSeller(PDO $pdo, int $buyerId, int $sellerId): ?array
{
    $statement = $pdo->prepare(
        'SELECT id, buyer_code, name, first_name, middle_name, last_name,
                email, mobile_number, customer_type, membership_expires_at, created_at
         FROM users WHERE id = :buyer_id AND role = "buyer" AND seller_id = :seller_id'
    );
    $statement->execute(['buyer_id' => $buyerId, 'seller_id' => $sellerId]);
    $buyer = $statement->fetch();
    return $buyer ?: null;
}

function getPendingBuyerCode(PDO $pdo): string
{
    if (isset($_SESSION['pending_buyer_code']) &&
        is_string($_SESSION['pending_buyer_code']) &&
        preg_match('/^[A-Z0-9]{6}$/', $_SESSION['pending_buyer_code'])) {
        return $_SESSION['pending_buyer_code'];
    }

    $statement = $pdo->prepare('SELECT 1 FROM users WHERE buyer_code = :buyer_code LIMIT 1');
    $alphabet = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    do {
        $code = '';
        for ($index = 0; $index < 6; $index++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        $statement->execute(['buyer_code' => $code]);
    } while ($statement->fetchColumn());

    $_SESSION['pending_buyer_code'] = $code;
    return $code;
}

function isPendingBuyerCode(string $buyerCode): bool
{
    $pendingCode = $_SESSION['pending_buyer_code'] ?? null;
    return is_string($pendingCode) &&
        preg_match('/^[A-Z0-9]{6}$/', $pendingCode) &&
        hash_equals($pendingCode, $buyerCode);
}

function handleCreateBuyer(PDO $pdo, array $seller): void
{
    $buyerCode = (string) ($_POST['buyer_code'] ?? '');
    $firstName = trim((string) ($_POST['first_name'] ?? ''));
    $middleName = trim((string) ($_POST['middle_name'] ?? ''));
    $lastName = trim((string) ($_POST['last_name'] ?? ''));
    $name = composeFullName($firstName, $middleName, $lastName);
    $email = validateBuyerEmail((string) ($_POST['email'] ?? ''));
    $mobile = normalizePhilippineMobileNumber((string) ($_POST['mobile_number'] ?? ''));
    $password = (string) ($_POST['buyer_password'] ?? '');
    $customerType = (string) ($_POST['customer_type'] ?? 'regular');
    $deviceType = trim((string) ($_POST['device_type'] ?? ''));
    $model = trim((string) ($_POST['model'] ?? ''));
    $serial = trim((string) ($_POST['serial_number'] ?? ''));
    $purchaseDate = trim((string) ($_POST['purchase_date'] ?? ''));

    if (!isPendingBuyerCode($buyerCode)) {
        unset($_SESSION['pending_buyer_code']);
        setFlash('error', 'Refresh the form to get a valid automatic Buyer ID.');
        redirect('seller.php?page=add-buyer');
    }
    if ($firstName === '' || $lastName === '' || mb_strlen($name) > 120) {
        setFlash('error', 'Enter the buyer\'s first and last name. Their full name must be 120 characters or fewer.');
        redirect('seller.php?page=add-buyer');
    }
    if ($email === null) {
        setFlash('error', 'Enter a valid buyer email address (maximum 254 characters).');
        redirect('seller.php?page=add-buyer');
    }
    if ($mobile === null) {
        setFlash('error', 'Enter a Philippine mobile number with exactly 11 digits, starting with 09.');
        redirect('seller.php?page=add-buyer');
    }
    if (strlen($password) < 10) {
        setFlash('error', 'Buyer password must be at least 10 characters long.');
        redirect('seller.php?page=add-buyer');
    }
    if (!isset(CUSTOMER_TYPES[$customerType])) {
        setFlash('error', 'Choose a valid customer type.');
        redirect('seller.php?page=add-buyer');
    }
    $membershipExpiresAt = membershipExpirationDate($customerType);
    if (!in_array($deviceType, DEVICE_TYPES, true) ||
        $model === '' || mb_strlen($model) > 120 ||
        $serial === '' || mb_strlen($serial) > 100) {
        setFlash('error', 'Choose a device type and enter the device model and serial number for the purchase.');
        redirect('seller.php?page=add-buyer');
    }
    if ($purchaseDate !== '') {
        $date = DateTime::createFromFormat('Y-m-d', $purchaseDate);
        if (!$date || $date->format('Y-m-d') !== $purchaseDate) {
            setFlash('error', 'Enter a valid purchase date.');
            redirect('seller.php?page=add-buyer');
        }
    } else {
        $purchaseDate = null;
    }

    try {
        $pdo->beginTransaction();
        $statement = $pdo->prepare(
            'INSERT INTO users (username, buyer_code, name, first_name, middle_name, last_name, email, mobile_number, role, customer_type, membership_expires_at, password_hash, seller_id)
             VALUES (NULL, :buyer_code, :name, :first_name, :middle_name, :last_name, :email, :mobile_number, "buyer", :customer_type, :membership_expires_at, :password_hash, :seller_id)'
        );
        $statement->execute([
            'buyer_code' => $buyerCode,
            'name' => $name,
            'first_name' => $firstName,
            'middle_name' => $middleName !== '' ? $middleName : null,
            'last_name' => $lastName,
            'email' => $email,
            'mobile_number' => $mobile,
            'customer_type' => $customerType,
            'membership_expires_at' => $membershipExpiresAt,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'seller_id' => $seller['id'],
        ]);
        $buyerId = (int) $pdo->lastInsertId();
        $cardStatement = $pdo->prepare(
            'INSERT INTO device_cards (buyer_id, seller_id, device_type, model, serial_number, purchase_date)
             VALUES (:buyer_id, :seller_id, :device_type, :model, :serial_number, :purchase_date)'
        );
        $cardStatement->execute([
            'buyer_id' => $buyerId,
            'seller_id' => $seller['id'],
            'device_type' => $deviceType,
            'model' => $model,
            'serial_number' => $serial,
            'purchase_date' => $purchaseDate,
        ]);
        recordAuditEvent(
            $pdo,
            'buyer_registered',
            'Seller registered buyer account. Buyer ID: ' . $buyerCode . '. First device card added.',
            'buyer',
            $buyerId
        );
        $pdo->commit();
        unset($_SESSION['pending_buyer_code']);
        setFlash('success', 'Buyer account and buyer card created.');
        redirect('buyer_view.php?id=' . $buyerId);
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception->getCode() === '23000') {
            unset($_SESSION['pending_buyer_code']);
            setFlash('error', 'The buyer ID is already in use or the serial number is already registered.');
        } else {
            error_log('Buyer account creation failed: ' . $exception->getMessage());
            setFlash('error', 'The buyer account could not be saved. Check the application log and try again.');
        }
        redirect('seller.php?page=add-buyer');
    }
}

function handleUpdateBuyer(PDO $pdo, array $seller): void
{
    $buyerId = filter_var($_POST['buyer_id'] ?? null, FILTER_VALIDATE_INT);
    $buyerCode = strtoupper(trim((string) ($_POST['buyer_code'] ?? '')));
    $firstName = trim((string) ($_POST['first_name'] ?? ''));
    $middleName = trim((string) ($_POST['middle_name'] ?? ''));
    $lastName = trim((string) ($_POST['last_name'] ?? ''));
    $name = composeFullName($firstName, $middleName, $lastName);
    $email = validateBuyerEmail((string) ($_POST['email'] ?? ''));
    $mobile = normalizePhilippineMobileNumber((string) ($_POST['mobile_number'] ?? ''));
    $customerType = (string) ($_POST['customer_type'] ?? '');
    if (!$buyerId || !preg_match('/^[A-Z0-9-]{3,30}$/', $buyerCode) ||
        $firstName === '' || $lastName === '' || mb_strlen($name) > 120 ||
        $email === null || $mobile === null ||
        !isset(CUSTOMER_TYPES[$customerType])) {
        setFlash('error', 'Check the buyer ID, name, valid email address, 11-digit Philippine mobile number, and customer type.');
        redirect('buyer_edit.php?id=' . (int) $buyerId);
    }

    $existingBuyer = findBuyerForSeller($pdo, (int) $buyerId, (int) $seller['id']);
    if (!$existingBuyer) {
        setFlash('error', 'That buyer could not be found in your store.');
        redirect('seller.php?page=buyers');
    }
    $membershipExpiresAt = $existingBuyer['customer_type'] === $customerType
        ? $existingBuyer['membership_expires_at']
        : membershipExpirationDate($customerType);

    try {
        $pdo->beginTransaction();
        $statement = $pdo->prepare(
            'UPDATE users
             SET buyer_code = :buyer_code, name = :name, first_name = :first_name,
                 middle_name = :middle_name, last_name = :last_name, email = :email,
                 mobile_number = :mobile_number,
                 customer_type = :customer_type, membership_expires_at = :membership_expires_at
             WHERE id = :buyer_id AND seller_id = :seller_id AND role = "buyer"'
        );
        $statement->execute([
            'buyer_code' => $buyerCode,
            'name' => $name,
            'first_name' => $firstName,
            'middle_name' => $middleName !== '' ? $middleName : null,
            'last_name' => $lastName,
            'email' => $email,
            'mobile_number' => $mobile,
            'customer_type' => $customerType,
            'membership_expires_at' => $membershipExpiresAt,
            'buyer_id' => $buyerId,
            'seller_id' => $seller['id'],
        ]);
        if ($statement->rowCount() === 0 && !findBuyerForSeller($pdo, $buyerId, (int) $seller['id'])) {
            $pdo->rollBack();
            setFlash('error', 'That buyer could not be found in your store.');
            redirect('seller.php?page=buyers');
        }
        recordAuditEvent(
            $pdo,
            'buyer_updated',
            'Updated buyer account ' . $buyerCode . '.',
            'buyer',
            (int) $buyerId
        );
        $pdo->commit();
        setFlash('success-popup', 'Buyer information updated.');
        redirect('seller.php?page=buyers');
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception->getCode() === '23000') {
            setFlash('error', 'That buyer ID is already in use.');
        } else {
            error_log('Buyer information update failed: ' . $exception->getMessage());
            setFlash('error', 'Buyer information could not be updated. Check the application log and try again.');
        }
        redirect('buyer_edit.php?id=' . $buyerId);
    }
}

function handleDeleteBuyer(PDO $pdo, array $seller): void
{
    $buyerId = filter_var($_POST['buyer_id'] ?? null, FILTER_VALIDATE_INT);
    if (!$buyerId) {
        setFlash('error', 'Choose a valid buyer account.');
        redirect('seller.php?page=buyers');
    }

    $buyer = findBuyerForSeller($pdo, (int) $buyerId, (int) $seller['id']);
    if (!$buyer) {
        setFlash('error', 'That buyer could not be found in your store.');
        redirect('seller.php?page=buyers');
    }
    $pdo->beginTransaction();
    $statement = $pdo->prepare(
        'DELETE FROM users WHERE id = :buyer_id AND seller_id = :seller_id AND role = "buyer"'
    );
    $statement->execute(['buyer_id' => $buyerId, 'seller_id' => $seller['id']]);
    if ($statement->rowCount() === 1) {
        recordAuditEvent(
            $pdo,
            'buyer_deleted',
            'Deleted buyer account ' . $buyer['buyer_code'] . ' and its device cards.',
            'buyer',
            (int) $buyerId
        );
        $pdo->commit();
        setFlash('success-popup', 'Buyer account and its device cards were deleted.');
    } else {
        $pdo->rollBack();
        setFlash('error', 'That buyer could not be found in your store.');
    }
    redirect('seller.php?page=buyers');
}
