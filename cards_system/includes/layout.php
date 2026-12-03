<?php
declare(strict_types=1);

function renderHeader(string $title, ?array $user, ?array $flash = null): void
{
    $pageTitle = $title;
    require __DIR__ . '/../views/partials/header.php';
}

function renderFooter(): void
{
    require __DIR__ . '/../views/partials/footer.php';
}
