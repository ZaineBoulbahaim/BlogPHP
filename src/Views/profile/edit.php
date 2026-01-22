<?php
/**
 * Vista para editar perfil de usuario
 */
?>

<style>
.form-profile {
    max-width: 600px;
    margin: auto;
}
</style>

<div class="form-profile">

    <h1>Editar perfil</h1>

    <!-- Formulario de edición -->
    <form method="POST" action="/profile/update">

        <!-- Campo nombre -->
        <div class="mb-3">
            <label>Nombre</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="<?= htmlspecialchars($user['name']) ?>"
                required
            >
        </div>

        <!-- Campo biografía -->
        <div class="mb-3">
            <label>Biografía</label>
            <textarea
                name="bio"
                class="form-control"
                rows="4"
            ><?= htmlspecialchars($user['bio']) ?></textarea>
        </div>

        <!-- Botones -->
        <button class="btn btn-success">
            Guardar cambios
        </button>

        <a href="/profile" class="btn btn-secondary">
            Cancelar
        </a>
    </form>

</div>
