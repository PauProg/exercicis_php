<?php
// Si una página se olvida del título, no queremos un aviso en pantalla.
if (!isset($pageTitle)) {
    $pageTitle = 'Inicio';
}

$isLoggedIn = isset($_SESSION['user'], $_SESSION['name']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> · <?= SHOP_NAME ?></title>
    <link rel="stylesheet" href="<?= STYLESHEET ?>">
</head>
<body>

    <header class="site-header">
        <div class="site-header__inner">
            <a class="site-header__brand" href="<?= $isLoggedIn ? PRIVATE_PAGE : FORM_PAGE ?>">
                <img src="<?= LOGO_IMAGE ?>" alt="Logo de <?= SHOP_NAME ?>">
                <div class="site-header__text">
                    <h1><?= SHOP_NAME ?></h1>
                    <p class="site-header__slogan"><?= SHOP_SLOGAN ?></p>
                </div>
            </a>

            <nav class="site-header__user" aria-label="Cuenta">
                <?php if ($isLoggedIn): ?>
                    <span class="site-header__greeting">
                        Hola, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>
                    </span>
                    <a class="site-header__link site-header__link--ghost" href="<?= CLIENTS_PAGE ?>">Clientes</a>
                    <a class="site-header__link site-header__link--ghost" href="<?= PROFILE_PAGE ?>">Mi perfil</a>
                    <a class="site-header__link" href="<?= EXIT_PAGE ?>">Salir</a>
                <?php else: ?>
                    <a class="site-header__link" href="<?= LOGIN_PAGE ?>">Iniciar sesión</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
