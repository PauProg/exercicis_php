<?php
session_start();

require_once 'config.php';
require_once 'Client.php';
require_once 'funcions.php';

requireLogin();

$allClients = readClients();
$city = trim(is_string($_GET['city'] ?? null) ? $_GET['city'] : '');
$clients = $city === '' ? $allClients : array_values(array_filter(
    $allClients,
    static fn(Client $client): bool => stripos($client->getCity(), $city) !== false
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
                    <th scope="col">Iniciales</th>
                    <th scope="col">Nombre completo</th>
                    <th scope="col">Correo</th>
                    <th scope="col">Población</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= htmlspecialchars($client->initials(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($client->fullName(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($client->getEmail(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($client->getCity(), ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require 'footer.php'; ?>
