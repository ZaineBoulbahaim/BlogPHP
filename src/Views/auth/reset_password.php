<h1>Cambiar contraseña</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $e) echo "<li>$e</li>"; // Lista los errores recibidos desde el controlador ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($success) // Muestra mensaje de éxito si se ha enviado el link o cambiado la contraseña ?>
    </div>
<?php endif; ?>

<form method="post" action="/Projecte-Blog/public/reset-password" class="mt-3">
    <!-- Formulario para enviar nueva contraseña -->
    <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') // Token recibido para verificar la acción ?>">

    <div class="mb-3">
        <label for="password" class="form-label">Nueva contraseña</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Nueva contraseña" required>
        <!-- Campo donde el usuario ingresa su nueva contraseña -->
    </div>

    <div class="mb-3">
        <label for="password_confirm" class="form-label">Confirmar contraseña</label>
        <input type="password" name="password_confirm" id="password_confirm" class="form-control" placeholder="Repite la contraseña" required>
        <!-- Campo donde el usuario confirma la nueva contraseña -->
    </div>

    <button type="submit" class="btn btn-primary">Cambiar contraseña</button>
    <!-- Botón para enviar el formulario y actualizar la contraseña -->
</form>
