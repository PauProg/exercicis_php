<?php
session_start();

require_once 'config.php';
require_once 'funcions.php';

requireLogin();

$pageTitle = 'Mi perfil';
require 'header.php';
?>

<h2><?= greeting() ?>, <?= htmlspecialchars($_SESSION['name']) ?></h2>

<div class="ok">
    <p>Tu nombre de usuario es <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>.</p>
    <p>Has entrado a las <strong><?= htmlspecialchars($_SESSION['entrance']) ?></strong>.</p>
</div>

<h3>Ventajas de tu cuenta</h3>

<ul class="benefits">
    <li>Acceso a la zona privada de <?= SHOP_NAME ?>.</li>
    <li>Promociones exclusivas para clientes registrados.</li>
    <li>Puedes cerrar la sesión cuando quieras.</li>
</ul>

<div class="actions">
    <a class="back-link" href="<?= PRIVATE_PAGE ?>">Volver al panel</a>
    <a class="back-link back-link--secondary" href="<?= EXIT_PAGE ?>">Cerrar sesión</a>
</div>

<?php
require 'footer.php';
