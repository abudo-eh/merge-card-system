<?php
declare(strict_types=1);

function establishUserSession(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'role' => $user['role'],
        'display_name' => $user['name'],
        'buyer_code' => $user['buyer_code'],
        'username' => $user['username'],
        'seller_id' => isset($user['seller_id']) ? (int) $user['seller_id'] : null,
    ];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function handleLogin(PDO $pdo): void
{
    $account = trim((string) ($_POST['account'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($account === '' || $password === '') {
        setFlash('error', 'Enter your account ID and password.');
        redirect();
    }

    $statement = $pdo->prepare(
        'SELECT id, username, buyer_code, name, role, password_hash, seller_id
         FROM users
         WHERE (username = :seller_account AND role = "seller")
            OR (buyer_code = :buyer_account AND role = "buyer")
         LIMIT 1'
    );
    $statement->execute([
        'seller_account' => $account,
        'buyer_account' => $account,
    ]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        if ($user) {
            recordAuditEvent(
                $pdo,
                'login_failed',
                'Failed sign-in attempt for this account.',
                'session',
                null,
                isset($user['seller_id']) ? (int) $user['seller_id'] : null,
                [
                    'id' => (int) $user['id'],
                    'role' => $user['role'],
                    'display_name' => $user['name'],
                    'seller_id' => isset($user['seller_id']) ? (int) $user['seller_id'] : null,
                ]
            );
        }
        setFlash('error', 'Those sign-in details were not recognized.');
        redirect();
    }

    recordAuditEvent(
        $pdo,
        'login',
        ucfirst((string) $user['role']) . ' signed in.',
        'session',
        null,
        isset($user['seller_id']) ? (int) $user['seller_id'] : null,
        [
            'id' => (int) $user['id'],
            'role' => $user['role'],
            'display_name' => $user['name'],
            'seller_id' => isset($user['seller_id']) ? (int) $user['seller_id'] : null,
        ]
    );
    establishUserSession($user);
    redirect($user['role'] === 'seller' ? 'seller.php' : 'buyer.php');
}

function handleBuyerRegistration(PDO $pdo): void
{
    if (currentUser() !== null) {
        redirect();
    }

    $firstName = trim((string) ($_POST['first_name'] ?? ''));
    $middleName = trim((string) ($_POST['middle_name'] ?? ''));
    $lastName = trim((string) ($_POST['last_name'] ?? ''));
    $name = composeFullName($firstName, $middleName, $lastName);
    $email = validateBuyerEmail((string) ($_POST['email'] ?? ''));
    $mobile = normalizePhilippineMobileNumber((string) ($_POST['mobile_number'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');
    $sellerId = filter_var($_POST['seller_id'] ?? null, FILTER_VALIDATE_INT);
    $buyerCode = (string) ($_POST['buyer_code'] ?? '');

    if (!isPendingBuyerCode($buyerCode)) {
        unset($_SESSION['pending_buyer_code']);
        setFlash('error', 'Refresh the form to get a valid automatic Buyer ID.');
        redirect('index.php?page=register');
    }
    if ($firstName === '' || $lastName === '' || mb_strlen($name) > 120) {
        setFlash('error', 'Enter your first and last name. Your full name must be 120 characters or fewer.');
        redirect('index.php?page=register');
    }
    if ($email === null) {
        setFlash('error', 'Enter a valid email address (maximum 254 characters).');
        redirect('index.php?page=register');
    }
    if ($mobile === null) {
        setFlash('error', 'Enter a Philippine mobile number with exactly 11 digits, starting with 09.');
        redirect('index.php?page=register');
    }
    if (strlen($password) < 10) {
        setFlash('error', 'Password must be at least 10 characters long.');
        redirect('index.php?page=register');
    }
    if ($password !== $passwordConfirm) {
        setFlash('error', 'The passwords do not match.');
        redirect('index.php?page=register');
    }
    if (!$sellerId) {
        setFlash('error', 'Choose the store where you purchased your device.');
        redirect('index.php?page=register');
    }

    $sellerQuery = $pdo->prepare(
        'SELECT id FROM users WHERE id = :seller_id AND role = "seller"'
    );
    $sellerQuery->execute(['seller_id' => $sellerId]);
    if (!$sellerQuery->fetch()) {
        setFlash('error', 'That store could not be found. Choose a listed store.');
        redirect('index.php?page=register');
    }

    try {
        $pdo->beginTransaction();
        $statement = $pdo->prepare(
            'INSERT INTO users (username, buyer_code, name, first_name, middle_name, last_name, email, mobile_number, role, customer_type, password_hash, seller_id)
             VALUES (NULL, :buyer_code, :name, :first_name, :middle_name, :last_name, :email, :mobile_number, "buyer", "regular", :password_hash, :seller_id)'
        );
        $statement->execute([
            'buyer_code' => $buyerCode,
            'name' => $name,
            'first_name' => $firstName,
            'middle_name' => $middleName !== '' ? $middleName : null,
            'last_name' => $lastName,
            'email' => $email,
            'mobile_number' => $mobile,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'seller_id' => $sellerId,
        ]);
        $buyerId = (int) $pdo->lastInsertId();
        $newBuyer = [
            'id' => $buyerId,
            'role' => 'buyer',
            'name' => $name,
            'buyer_code' => $buyerCode,
            'username' => null,
            'seller_id' => (int) $sellerId,
        ];
        recordAuditEvent(
            $pdo,
            'buyer_registered',
            'Buyer account registered with ID ' . $buyerCode . '.',
            'buyer',
            (int) $newBuyer['id'],
            (int) $sellerId,
            $newBuyer
        );
        $pdo->commit();
        unset($_SESSION['pending_buyer_code']);
        establishUserSession($newBuyer);
        setFlash('success', 'Your account is ready. The store can now add your buyer card.');
        redirect('buyer.php');
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        unset($_SESSION['user']);
        if ($exception->getCode() === '23000') {
            unset($_SESSION['pending_buyer_code']);
            setFlash('error', 'The generated Buyer ID is no longer available. Refresh the form to get a new one.');
        } else {
            error_log('Buyer self-registration failed: ' . $exception->getMessage());
            setFlash('error', 'Your account could not be created. Check the application log and try again.');
        }
        redirect('index.php?page=register');
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        unset($_SESSION['user']);
        throw $exception;
    }
}
