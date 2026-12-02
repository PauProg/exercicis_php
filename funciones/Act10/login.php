<?php
session_start();

require_once 'config.php';
require_once 'funcions.php';

$errors = [];
$attempts = (int) ($_SESSION['login_attempts'] ?? 0);
$blocked = $attempts >= MAX_LOGIN_ATTEMPTS;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$blocked) {
    $user = strtolower(field('user'));
    $pass = $_POST['pass'] ?? '';

    $data = validateCredentials($user, $pass);

    if ($data === null) {
        $attempts++;
        $_SESSION['login_attempts'] = $attempts;
        $blocked = $attempts >= MAX_LOGIN_ATTEMPTS;

        if ($blocked) {
            $errors[] = 'Has superado el número máximo de intentos. Cierra el navegador para reiniciar la sesión.';
        } else {
            $remaining = MAX_LOGIN_ATTEMPTS - $attempts;
            $errors[] = 'Credenciales incorrectas. Te quedan ' . $remaining . ' intento' . ($remaining === 1 ? '' : 's') . '.';
        }
    } else {
        unset($_SESSION['login_attempts']);

        session_regenerate_id(true);

        $_SESSION['user'] = $user;
        $_SESSION['name'] = $data['name'] ?? $user;
        $_SESSION['entrance'] = date('H:i:s');

        $target = safeRedirectTarget($_SESSION['redirect_after_login'] ?? PRIVATE_PAGE);
        unset($_SESSION['redirect_after_login']);

        header('Location: ' . $target);
        exit;
    }
}

if ($blocked && count($errors) === 0) {
    $errors[] = 'Has superado el número máximo de intentos. Cierra el navegador para reiniciar la sesión.';
}

$pageTitle = 'Iniciar sesión';
require 'header.php';
?>

<h2>Entra en tu cuenta</h2>

<?php if (count($errors) > 0): ?>
    <div class="error-box">
        <h2 class="error-title">No se ha podido iniciar sesión</h2>
        <ul class="error-list">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= LOGIN_PAGE ?>" method="post">
    <label for="user">Nombre de usuario</label>
    <input type="text" id="user" name="user" autocomplete="username" <?= $blocked ? 'disabled' : '' ?>>

    <label for="pass">Contraseña</label>
    <input type="password" id="pass" name="pass" autocomplete="current-password" <?= $blocked ? 'disabled' : '' ?>>

    <button type="submit" <?= $blocked ? 'disabled' : '' ?>>Entrar</button>

    <p class="form-footer">
        ¿No tienes cuenta? <a href="<?= FORM_PAGE ?>">Regístrate</a>
    </p>
</form>

<?php
require 'footer.php';
