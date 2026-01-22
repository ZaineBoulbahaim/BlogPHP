<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title text-center mb-4">Recuperar contraseña</h2>

                    <!-- Errores -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Mensajes de éxito -->
                    <?php if (!empty($successMessage)): ?>
                        <div class="alert alert-success">
                            <?= htmlspecialchars($successMessage) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Formulario -->
                    <form method="post" action="/Projecte-Blog/public/forgot-password">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Tu email" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Enviar enlace</button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="/Projecte-Blog/public/login">Volver al login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
