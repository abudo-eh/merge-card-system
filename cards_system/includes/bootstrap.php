<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => $isHttps,
    'samesite' => 'Lax',
]);
session_start();

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function composeFullName(string $firstName, string $middleName, string $lastName): string
{
    $nameParts = array_map('trim', [$firstName, $middleName, $lastName]);
    return implode(' ', array_filter($nameParts, static function (string $part): bool {
        return $part !== '';
    }));
}

function splitFullName(string $name): array
{
    $nameParts = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    if ($nameParts === []) {
        return ['first_name' => '', 'middle_name' => '', 'last_name' => ''];
    }

    $firstName = array_shift($nameParts);
    $lastName = count($nameParts) > 0 ? array_pop($nameParts) : '';
    return [
        'first_name' => $firstName,
        'middle_name' => implode(' ', $nameParts),
        'last_name' => $lastName,
    ];
}

function validateBuyerEmail(string $email): ?string
{
    $email = trim($email);
    if ($email === '' || strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return null;
    }

    return $email;
}

function appUrl(string $path = ''): string
{
    $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..') ?: __DIR__ . '/..');
    $documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
    $basePath = '';

    if ($documentRoot !== '' && str_starts_with($projectRoot, $documentRoot)) {
        $basePath = trim(substr($projectRoot, strlen($documentRoot)), '/');
        $basePath = $basePath === '' ? '' : '/' . $basePath;
    } else {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
        $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
        if ($basePath === '.' || $basePath === '/') {
            $basePath = '';
        }
    }

    $path = ltrim($path, '/');
    return $basePath . '/' . $path;
}

function normalizePhilippineMobileNumber(string $mobile): ?string
{
    if (preg_match('/^09[0-9]{9}$/', $mobile) !== 1) {
        return null;
    }

    return '+63' . substr($mobile, 1);
}

function membershipExpirationDate(string $customerType): ?string
{
    $years = [
        'regular' => null,
        'vip' => 2,
        'premium_vip' => 5,
    ];
    if (!array_key_exists($customerType, $years)) {
        throw new InvalidArgumentException('Unknown customer membership level.');
    }
    if ($years[$customerType] === null) {
        return null;
    }

    return (new DateTimeImmutable('today'))
        ->modify('+' . $years[$customerType] . ' years')
        ->format('Y-m-d');
}

function redirect(string $location = 'index.php'): void
{
    $routes = [
        'index.php' => 'index.php',
        'actions.php' => 'controllers/actions.php',
        'seller.php' => 'controllers/seller.php',
        'buyer.php' => 'controllers/buyer.php',
        'logout.php' => 'controllers/logout.php',
        'buyer_view.php' => 'controllers/buyers/view.php',
        'buyer_edit.php' => 'controllers/buyers/edit.php',
        'buyer_delete.php' => 'controllers/buyers/delete.php',
        'view.php' => 'controllers/cards/view.php',
        'edit.php' => 'controllers/cards/edit.php',
        'delete.php' => 'controllers/cards/delete.php',
        'add.php' => 'controllers/cards/add.php',
    ];

    $position = strpos($location, '?');
    $file = $position === false ? $location : substr($location, 0, $position);
    $query = $position === false ? '' : substr($location, $position);
    if (isset($routes[$file])) {
        $location = $routes[$file] . $query;
    }

    header('Location: ' . appUrl($location), true, 303);
    exit;
}

function currentUser(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user'])
        ? $_SESSION['user']
        : null;
}

function requireRole(array $roles): array
{
    $user = currentUser();
    if ($user === null) {
        redirect();
    }
    if (!in_array($user['role'], $roles, true)) {
        redirect();
    }
    return $user;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function takeFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    if (!is_string($submitted) || !hash_equals(csrfToken(), $submitted)) {
        http_response_code(400);
        exit('The form expired. Refresh the page and try again.');
    }
}

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/audit.php';
require_once __DIR__ . '/buyers.php';
require_once __DIR__ . '/cards.php';
require_once __DIR__ . '/layout.php';
