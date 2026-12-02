<?php
// Uso desde la terminal: php convert.php csv json (o php convert.php json csv).
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once 'config.php';
require_once 'funcions.php';

if ($argc !== 3 || !convertClients($argv[1], $argv[2])) {
    fwrite(STDERR, "No se ha convertido: comprueba los formatos y que el destino no exista.\n");
    exit(1);
}

echo "Clientes convertidos sin borrar el archivo original.\n";
