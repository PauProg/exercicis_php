<?php
session_start();

require_once 'config.php';
require_once 'funcions.php';

requireLogin();

$pageTitle = 'Tu área privada';
require 'header.php';

$summary = [];
foreach (['user', 'name', 'entrance'] as $key) {
    if (isset($_SESSION[$key])) {
        $summary[$key] = $_SESSION[$key];
    }
}
?>

<h2><?= greeting() ?>, <?= htmlspecialchars($_SESSION['name']) ?></h2>

<p>Has entrado a las <strong><?= htmlspecialchars($_SESSION['entrance']) ?></strong>.</p>

<table class="summary-table">
    <?php foreach ($summary as $key => $value): ?>
        <tr>
            <th><?= htmlspecialchars(label($key)) ?></th>
            <td><?= htmlspecialchars((string) $value) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<div class="actions">
    <a class="back-link" href="<?= PROFILE_PAGE ?>">Mi perfil</a>
    <a class="back-link back-link--secondary" href="<?= EXIT_PAGE ?>">Cerrar sesión</a>
</div>

<?php
require 'footer.php';
