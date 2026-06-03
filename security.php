<?php
/**
 * Shared security utilities: CSRF tokens, input sanitisation, HTTP headers.
 */

// ---------- session / CSRF ----------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function generate_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ---------- output escaping ----------
function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// ---------- input validation helpers ----------
function validate_phone(string $phone): bool
{
    // Allow digits, spaces, dashes, dots, plus sign; 7-20 chars.
    return (bool) preg_match('/^\+?[\d\s\.\-]{7,20}$/', $phone);
}

function validate_statut(string $statut): bool
{
    $allowed = ['EN ATTENTE', 'EN COURS', 'LIVRE'];
    return in_array($statut, $allowed, true);
}

function sanitize_text(string $input, int $max_length = 255): string
{
    return mb_substr(trim($input), 0, $max_length, 'UTF-8');
}

// ---------- security headers ----------
function send_security_headers(): void
{
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; style-src 'self'");
}
