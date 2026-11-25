<?php
session_start();

require_once 'config.php';

// 1. Vaciamos los datos
$_SESSION = [];

// 2. Borramos las cookies del navegador
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );

    /*
        Alejandra nos tenemos que memorizar todo eso para el examen? Que
        nos quieres matar?
    */
}

// 3. Destruimos la sesión del servidor
session_destroy();

header('Location: ' . LOGIN_PAGE);
exit;
