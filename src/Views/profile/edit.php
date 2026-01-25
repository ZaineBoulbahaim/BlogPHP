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
.profile-avatar-preview {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 10px;
}
</style>

<div class="form-profile">

    <h1>Editar perfil</h1>

    <!-- Mostrar errores flash -->
    <?php if ($errors = \App\Utils\Session::get('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
            </ul>
        </div>
        <?php \App\Utils\Session::remove('errors'); ?>
    <?php endif; ?>

    <!-- Formulario de edición -->
    <form method="POST" action="<?= baseUrl('/profile/update') ?>" enctype="multipart/form-data">

        <!-- Avatar actual y selector -->
        <div class="mb-3 text-center">
            <?php if (!empty($user['avatar'])): ?>
                <img src="/assets/images/avatars/<?= htmlspecialchars($user['avatar']) ?>" class="profile-avatar-preview" id="avatarPreview">
            <?php else: ?>
                <img src="/Projecte-Blog/public/assets/images/default-avatar.png" class="profile-avatar-preview" id="avatarPreview">
            <?php endif; ?>
            <input type="file" name="avatar" class="form-control mt-2" onchange="previewAvatar(event)">
        </div>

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
        <button class="btn btn-success">Guardar cambios</button>
        <a href="/profile" class="btn btn-secondary">Cancelar</a>
    </form>

</div>

<script>
function previewAvatar(event) {
    const output = document.getElementById('avatarPreview');
    output.src = URL.createObjectURL(event.target.files[0]);
}
</script>
