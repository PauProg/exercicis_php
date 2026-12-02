<?php
/**
 * Configuración general del proyecto.
 * Este archivo NO escribe nada en pantalla.
 */

date_default_timezone_set('Europe/Madrid');

// Datos de la tienda
const SHOP_NAME   = 'Ampitazas';
const SHOP_SLOGAN = '(Si pones que te llamas Ampeter hay sorpresa)';
const SHOP_EMAIL  = 'hola@ampitazas.com';

// Reglas de validación
const MIN_USER           = 4;
const MIN_PASS           = 6;
const MIN_AGE            = 16;
const PHONE_LENGTH       = 9;
const POSTAL_CODE_LENGTH = 5;
const MAX_LOGIN_ATTEMPTS = 3;

// Rutas
const STYLESHEET   = 'css/style.css';
const FORM_PAGE    = 'register.php';
const PROCESS_PAGE = 'process.php';
const THANKS_PAGE  = 'gracies.php';
const LOGIN_PAGE   = 'login.php';
const PRIVATE_PAGE = 'private.php';
const PROFILE_PAGE = 'profile.php';
const CLIENTS_PAGE = 'clients.php';
const EXIT_PAGE    = 'exit.php';
const USERS_FILE   = __DIR__ . '/data/users.json';

// Imágenes
const LOGO_IMAGE    = 'src/assets/ampitaza-logo.webp';
const SUCCESS_IMAGE = 'src/assets/foto-ampeter.jpeg';

// Usuarios
const USERS = [
    'pau' => [
        'name' => 'Pau Medina Vázquez',
        'surnames' => 'Medina Vázquez',
        'email' => 'paumedvazquez@gmail.com',
        'phone' => '653853861',
        'city' => 'Polinyà',
        'hash' => '$2y$12$tchnnQqayv8FrXN67Yv0rO6UqVbWYNDkzu2mpF72mCKldkF2wpv8W', // paumedina
    ],
    'ampeter' => [
        'name' => 'Andrés López Ruitorta',
        'surnames' => 'López Ruitorta',
        'email' => 'ampeterby7@gmail.com',
        'phone' => '672537162',
        'city' => 'Andorra',
        'hash' => '$2y$12$nJNd63XHRBUehS7nO482uOd99fCUUvpdjF9KbETJQ0/u998eMhpKa', // ampeterby7
    ],
];

// Archivos de clientes
const DATA_FOLDER = __DIR__ . '/data';
const CSV_FILE = DATA_FOLDER . '/clients.csv';
const JSON_FILE = DATA_FOLDER . '/clients.json';

/* Cambia solo esta línea para elegir el formato de clientes: 'csv' o 'json'. */
const DATA_FORMAT = 'csv';
