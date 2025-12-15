<?php
// helpers.php

// Convertir HTML seguro
function e($s){
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// Formato de número paraguayo
function gs($n){
    return number_format((float)$n, 0, ',', '.');
}

// Pasar un texto a mayúsculas (UTF-8 seguro)
function toUpper($str){
    return mb_strtoupper(trim((string)$str), 'UTF-8');
}

// Formatear fecha dd/mm/yyyy
function fdate($f){
    if (!$f) return '';
    $t = strtotime($f);
    return $t ? date('d/m/Y', $t) : $f;
}

// ============================
// AUTH / SESSION / PERMISOS
// ============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function currentPath(): string {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = parse_url($uri, PHP_URL_PATH);
    return basename($path ?: '');
}

function isLoggedIn(): bool {
    return !empty($_SESSION['usuario_id']);
}

function requireLogin(): void {
    // No redirigir desde login.php a login.php (evita loop)
    if (currentPath() === 'login.php') return;

    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function isAdmin(): bool {
    return (($_SESSION['rol'] ?? '') === 'ADMINISTRADOR');
}

function canPerm(string $codigo): bool {
    // Admin: acceso total
    if (isAdmin()) return true;

    $perms = $_SESSION['permisos'] ?? [];
    return in_array($codigo, $perms, true);
}

function requirePerm(string $codigo): void {
    requireLogin();

    if (!canPerm($codigo)) {
        http_response_code(403);
        echo "<h2>Acceso denegado</h2><p>No tienes permisos para acceder a esta sección.</p>";
        exit;
    }
}
function requireRole($roles): void {
    requireLogin();

    if (is_string($roles)) {
        $roles = [$roles];
    }

    $rol = $_SESSION['rol'] ?? '';
    if (!in_array($rol, $roles, true)) {
        http_response_code(403);
        echo "<h2>Acceso denegado</h2><p>No tienes permisos para acceder a esta sección.</p>";
        exit;
    }
}

