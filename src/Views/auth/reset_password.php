<h1>Cambiar contraseña</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<form method="post" action="/Projecte-Blog/public/reset-password" class="mt-3">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">
    
    <div class="mb-3">
        <label for="password" class="form-label">Nueva contraseña</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Nueva contraseña" required>
    </div>

    <div class="mb-3">
        <label for="password_confirm" class="form-label">Confirmar contraseña</label>
        <input type="password" name="password_confirm" id="password_confirm" class="form-control" placeholder="Repite la contraseña" required>
    </div>

    <button type="submit" class="btn btn-primary">Cambiar contraseña</button>
</form>
