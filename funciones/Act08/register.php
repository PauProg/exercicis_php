<?php
require_once 'config.php';

$pageTitle = 'Regístrate';

require 'header.php';
?>

<form action="<?= PROCESS_PAGE ?>" method="post">
    <h2 class="form-title">Regístrate</h2>

    <fieldset>
        <legend>Datos personales</legend>

        <label for="name">
            Nombre
            <input type="text" name="name" id="name" placeholder="John" autocomplete="given-name">
        </label>

        <label for="surnames">
            Apellidos
            <input type="text" name="surnames" id="surnames" placeholder="Doe Does" autocomplete="family-name">
        </label>

        <label for="birthdate">
            Fecha de nacimiento
            <input type="date" name="birthdate" id="birthdate">
        </label>

        <label for="phone">
            Teléfono
            <input type="tel" name="phone" id="phone" placeholder="678901234" pattern="[0-9]{9}" maxlength="9" inputmode="numeric" title="9 números sin espacios" autocomplete="tel">
        </label>
    </fieldset>

    <fieldset>
        <legend>Datos de la cuenta</legend>

        <label for="email">
            Correo
            <input type="email" name="email" id="email" placeholder="johndoe@email.com" autocomplete="email">
        </label>

        <label for="rep-email">
            Repetir correo
            <input type="email" name="rep-email" id="rep-email" placeholder="johndoe@email.com" autocomplete="email">
        </label>

        <label for="username">
            Nombre de usuario
            <input type="text" name="username" id="username" placeholder="johndoee_" autocomplete="username">
        </label>

        <label for="pass">
            Contraseña
            <input type="password" name="pass" id="pass" autocomplete="new-password">
        </label>

        <label for="rep-pass">
            Repetir contraseña
            <input type="password" name="rep-pass" id="rep-pass" autocomplete="new-password">
        </label>
    </fieldset>

    <fieldset>
        <legend>Dirección</legend>

        <label for="street">
            Calle y número
            <input type="text" name="street" id="street" placeholder="Carrer de Lacy, 34" autocomplete="street-address">
        </label>

        <label for="city">
            Población
            <input type="text" name="city" id="city" placeholder="Sabadell" autocomplete="address-level2">
        </label>

        <label for="postal-code">
            Código postal
            <input type="text" name="postal-code" id="postal-code" placeholder="08202" autocomplete="postal-code">
        </label>
    </fieldset>

    <fieldset>
        <legend>Preferencias</legend>

        <label for="type">
            Tipo de cliente
            <select name="type" id="type">
                <option value="">---</option>
                <option value="ampeter-fan">Fan de ampeter</option>
                <option value="ampeter-lover">Enamorado de ampeter</option>
                <option value="ampeter-stalker">Acosador de ampeter</option>
            </select>
        </label>

        <div class="how-found-us-radio">
            <p>¿Cómo nos has conocido?</p>

            <label>
                <input type="radio" name="how-found-us" value="instagram">
                Instagram
            </label>

            <label>
                <input type="radio" name="how-found-us" value="tiktok">
                TikTok
            </label>

            <label>
                <input type="radio" name="how-found-us" value="youtube">
                YouTube
            </label>

            <label>
                <input type="radio" name="how-found-us" value="friend">
                Un amigo o amiga
            </label>

            <label>
                <input type="radio" name="how-found-us" value="other">
                Otro
            </label>
        </div>

        <label for="accept-bulletin">
            <input type="checkbox" name="accept-bulletin" id="accept-bulletin" value="yes">
            Acepto recibir promociones y ofertas de <?= SHOP_NAME ?>, además de envíos periódicos de fotos provocativas de ampeterby7.
        </label>

        <label for="accept-conditions">
            <input type="checkbox" name="accept-conditions" id="accept-conditions" value="yes">
            He leído y acepto las condiciones de uso y no sé qué más.
        </label>
    </fieldset>

    <button type="submit">Enviar</button>

    <p class="form-footer">
        ¿Ya tienes cuenta? <a href="<?= LOGIN_PAGE ?>">Inicia sesión</a>
    </p>
</form>

<?php
require 'footer.php';
