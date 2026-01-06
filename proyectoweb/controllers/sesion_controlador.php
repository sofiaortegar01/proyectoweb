<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function auth_login($user) {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => $user['id'],
        'nombre' => $user['nombre'],
        'correo' => $user['correo'],
        'rol' => $user['rol']
    ];
}

function auth_logout() {
    session_unset();
    session_destroy();
}

function auth_user() {
    return $_SESSION['user'] ?? null;
}
