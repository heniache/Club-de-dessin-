<?php
require_once __DIR__ . '/../enum/UserRole.php';

function requireLogin(): void
{
    if (!isset($_SESSION['userId']) || empty($_SESSION['userId'])) {
        header('Location: connexion.php');
        exit;
    }

    if (!isset($_SESSION['role']) || empty($_SESSION['role'])) {
        header('Location: connexion.php');
        exit;
    }
}

function requireRole(UserRole ...$roles): bool
{
    requireLogin();
    $userRole = $_SESSION['role'];
    $allowedRoles = array_map(fn($r) => $r->value, $roles);
    if (!in_array($userRole, $allowedRoles, true)) {
        header('Location: connexion.php');
        exit;
    }
    return 1;
}