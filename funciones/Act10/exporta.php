<?php
session_start();

require_once 'config.php';
require_once 'Client.php';
require_once 'funcions.php';

requireLogin();

$clients = array_map(static fn(Client $client): array => $client->toArray(), readClients());
$json = json_encode($clients, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
if ($json === false) {
    http_response_code(500);
    exit('No se han podido exportar los clientes.');
}

header('Content-Type: application/json; charset=utf-8');
header('Content-Disposition: attachment; filename="clients.json"');
header('X-Content-Type-Options: nosniff');
echo $json;
