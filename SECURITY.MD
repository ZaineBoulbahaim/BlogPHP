# 🛡️ Seguridad y Buenas Prácticas

Se han implementado múltiples capas de seguridad para proteger la integridad del sistema y los datos del usuario.

## 🔒 Medidas Implementadas
1. **Prevención de SQL Injection**: Uso exclusivo de **PDO Prepared Statements** en todos los modelos.
2. **Protección XSS**: Escapado de datos en las vistas mediante funciones de sanitización antes de imprimir HTML.
3. **Protección CSRF**: Generación de tokens únicos en formularios `POST` para evitar ataques de falsificación de petición en sitios cruzados.
4. **Seguridad de Passwords**: Uso de la función `password_hash()` con el algoritmo **BCrypt**.
5. **Control de Acceso (RBAC/Middlewares)**:
   - `AuthMiddleware`: Impide el acceso a áreas privadas a usuarios no logueados.
   - `OwnerMiddleware`: Verifica que un usuario solo pueda editar o borrar sus propios posts.
6. **Validación Dual**: Las validaciones se realizan en el cliente (JS) para mejorar la UX y en el servidor (PHP) para garantizar la seguridad.
7. **Seguridad en Archivos**: Validación de tipos MIME y tamaño en la subida de avatares/imágenes.