<?php
session_start();

require_once 'config.php';
require_once 'funcions.php';

requireLogin();

$allClients = readClients();
$city = trim(is_string($_GET['city'] ?? null) ? $_GET['city'] : '');
$clients = $city === '' ? $allClients : array_values(array_filter(
    $allClients,
    static fn(array $client): bool => stripos($client['city'] ?? '', $city) !== false
));

$pageTitle = 'Clientes registrados';
require 'header.php';
?>

<h2 id="clients-title">Clientes registrados</h2>

<div class="actions">
    <a class="back-link" href="<?= FORM_PAGE ?>">Registrar un cliente</a>
    <a class="back-link back-link--secondary" href="exporta.php">Descargar JSON</a>
</div>

<search class="client-search">
    <form action="<?= CLIENTS_PAGE ?>" method="get" role="search">
        <label for="city">Filtrar por población</label>
        <input type="search" name="city" id="city" value="<?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Buscar</button>
        <?php if ($city !== ''): ?>
            <a href="<?= CLIENTS_PAGE ?>">Quitar filtro</a>
        <?php endif; ?>
    </form>
</search>

<?php if ($allClients === []): ?>
    <p>No hay clientes registrados. <a href="<?= FORM_PAGE ?>">Ir al formulario</a>.</p>
<?php elseif ($clients === []): ?>
    <p>No hay clientes en esa población.</p>
<?php else: ?>
    <p><?= count($clients) ?> cliente<?= count($clients) === 1 ? '' : 's' ?> <?= $city === '' ? 'registrado' . (count($clients) === 1 ? '' : 's') : 'encontrado' . (count($clients) === 1 ? '' : 's') ?>.</p>
    <div class="clients-table-wrapper" role="region" aria-labelledby="clients-title" tabindex="0">
        <table class="clients-table">
            <thead>
                <tr>
                    <?php foreach (array_keys($clients[0]) as $field): ?>
                        <th scope="col"><?= htmlspecialchars(label($field), ENT_QUOTES, 'UTF-8') ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <?php foreach ($client as $value): ?>
                            <td><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require 'footer.php'; ?>
