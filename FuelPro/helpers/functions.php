<?php

declare(strict_types=1);

/** Escapes text for safe output in HTML (prevents XSS). */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(float|int|string|null $value): string
{
    return '₱' . number_format((float) $value, 2);
}

function liters(float|int|string|null $value): string
{
    return number_format((float) $value, 2) . ' L';
}

function formatDate(string|null $value, bool $withTime = false): string
{
    if ($value === null || $value === '') {
        return '—';
    }

    return date($withTime ? 'M d, Y h:i A' : 'M d, Y', strtotime($value));
}

function routeUrl(string $route, array $params = []): string
{
    $url = 'index.php?route=' . urlencode($route);

    if ($params !== []) {
        $url .= '&' . http_build_query($params);
    }

    return $url;
}

/** Hidden CSRF input that every POST form must contain. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token'] ?? '') . '">';
}
