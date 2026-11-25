<?php
/**
 * Funciones propias del proyecto.
 * Este archivo NO escribe nada en pantalla.
 */

/**
 * Recoge un campo de texto del formulario ya limpio de espacios.
 *
 * @param string $field   Nombre del campo (el atributo name del formulario)
 * @param string $default Valor si el campo no ha llegado
 * @return string         El valor limpio
 */
function field(string $field, string $default = ''): string
{
    return trim($_POST[$field] ?? $default);
}

/**
 * Convierte la clave del array en una etiqueta legible.
 *
 * @param string $key Clave del array ('postal-code', 'birthdate'...)
 * @return string     Etiqueta para mostrar en la tabla
 */
function label(string $key): string
{
    $labels = [
        'name'              => 'Nombre',
        'surnames'          => 'Apellidos',
        'birthdate'         => 'Fecha de nacimiento',
        'phone'             => 'Teléfono',
        'email'             => 'Correo',
        'username'          => 'Nombre de usuario',
        'passwordHash'      => 'Contraseña',
        'street'            => 'Calle y número',
        'city'              => 'Población',
        'postal-code'       => 'Código postal',
        'type'              => 'Tipo de cliente',
        'how-found-us'      => 'Cómo nos ha conocido',
        'accept-bulletin'   => 'Promociones',
        'accept-conditions' => 'Condiciones aceptadas',
        'usercode'          => 'Código de usuario',
        'user'              => 'Usuario',
        'entrance'          => 'Hora de entrada',
    ];

    return $labels[$key] ?? ucfirst($key);
}

/**
 * Convierte una fecha del formulario al formato de pantalla.
 *
 * @param string $date Fecha en formato Y-m-d
 * @return string      Fecha en formato d/m/Y, o el valor original si no es válida
 */
function formatDate(string $date): string
{
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    $errors = DateTimeImmutable::getLastErrors();

    if ($parsed === false || ($errors !== false && $errors['warning_count'] > 0)) {
        return $date;
    }

    return $parsed->format('d/m/Y');
}

/**
 * Genera el código de usuario a partir de los apellidos.
 *
 * @param string $surnames Apellidos del usuario
 * @return string          Prefijo de tres letras en mayúsculas y cuatro cifras
 */
function userCode(string $surnames): string
{
    $prefix = mb_strtoupper(mb_substr($surnames, 0, 3), 'UTF-8');
    $prefix = $prefix === '' ? 'USR' : $prefix;

    return $prefix . '-' . random_int(1000, 9999);
}

/**
 * Carga los usuarios guardados en el archivo JSON.
 *
 * @return array Usuarios registrados desde el formulario
 */
function loadStoredUsers(): array
{
    if (!is_file(USERS_FILE)) {
        return [];
    }

    $contents = file_get_contents(USERS_FILE);

    if ($contents === false || $contents === '') {
        return [];
    }

    $users = json_decode($contents, true);

    return is_array($users) ? $users : [];
}

/**
 * Junta los usuarios fijos de config.php con los registrados.
 *
 * @return array Todos los usuarios disponibles para iniciar sesión
 */
function allUsers(): array
{
    return USERS + loadStoredUsers();
}

/**
 * Comprueba un usuario y una contraseña contra la lista de usuarios.
 *
 * @param string $user Nombre de usuario escrito en el formulario
 * @param string $pass Contraseña escrita en el formulario
 * @return array|null  Datos del usuario, o null si no son correctos
 */
function validateCredentials(string $user, string $pass): ?array
{
    $users = allUsers();

    if (!isset($users[$user]['hash'])) {
        return null;
    }

    if (!password_verify($pass, $users[$user]['hash'])) {
        return null;
    }

    return $users[$user];
}

/**
 * Comprueba si un nombre de usuario ya existe.
 *
 * @param string $username Nombre de usuario a comprobar
 * @return bool            True si ya está ocupado
 */
function usernameExists(string $username): bool
{
    $users = allUsers();

    return isset($users[$username]);
}

/**
 * Comprueba si un correo ya está registrado.
 *
 * @param string $email Correo a comprobar
 * @return bool         True si ya está registrado
 */
function emailExists(string $email): bool
{
    foreach (allUsers() as $user) {
        if (isset($user['email']) && strcasecmp($user['email'], $email) === 0) {
            return true;
        }
    }

    return false;
}

/**
 * Guarda un usuario nuevo en el archivo JSON.
 *
 * @param string $username Nombre de usuario
 * @param array  $data     Datos del usuario (name, hash, email, type)
 * @return bool            True si se ha guardado correctamente
 */
function saveUser(string $username, array $data): bool
{
    $users = loadStoredUsers();

    if (isset(USERS[$username]) || isset($users[$username])) {
        return false;
    }

    $directory = dirname(USERS_FILE);

    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        return false;
    }

    $users[$username] = $data;

    $json = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    if ($json === false) {
        return false;
    }

    return file_put_contents(USERS_FILE, $json . PHP_EOL, LOCK_EX) !== false;
}

/**
 * Devuelve una página privada segura a partir de una ruta.
 *
 * @param string $target Ruta pedida por el navegador
 * @return string        Página permitida para redirigir
 */
function safeRedirectTarget(string $target): string
{
    $path = parse_url($target, PHP_URL_PATH);
    $page = is_string($path) ? basename($path) : '';

    $allowed = [PRIVATE_PAGE, PROFILE_PAGE];

    return in_array($page, $allowed, true) ? $page : PRIVATE_PAGE;
}

/**
 * Portero de las páginas privadas.
 * Si no hay sesión, guarda la página pedida y manda al login.
 *
 * @return void
 */
function requireLogin(): void
{
    if (isset($_SESSION['user'])) {
        return;
    }

    $_SESSION['redirect_after_login'] = safeRedirectTarget($_SERVER['PHP_SELF'] ?? PRIVATE_PAGE);

    header('Location: ' . LOGIN_PAGE);
    exit;
}

/**
 * Devuelve un saludo según la hora actual.
 *
 * @param DateTimeImmutable|null $now Momento a comprobar (útil para pruebas)
 * @return string                    Buenos días, buenas tardes o buenas noches
 */
function greeting(?DateTimeImmutable $now = null): string
{
    $hour = (int) ($now ?? new DateTimeImmutable())->format('G');

    if ($hour < 12) {
        return 'Buenos días';
    }

    if ($hour < 20) {
        return 'Buenas tardes';
    }

    return 'Buenas noches';
}
