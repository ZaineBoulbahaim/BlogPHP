# 🗄️ Esquema de Base de Datos

Se utiliza **PDO** con sentencias preparadas para garantizar la integridad de los datos.

## 📊 Entidades Principales

### Tabla `users`
Almacena la información de los usuarios y credenciales (Passwords hasheadas con BCrypt).
- **Relaciones**: Un usuario tiene muchos (1:N) posts.

### Tabla `posts`
Contiene los artículos del blog.
- **Campos clave**: `slug` (único para SEO), `status` (draft, published, archived), `author_id` (FK).
- **Índices**: Fulltext en `title` y `content` para optimizar búsquedas.

## 📐 Relaciones (ERD)
- **Users (id)** <--- (author_id) **Posts**
- **ON DELETE CASCADE**: Si un usuario se elimina, sus posts asociados también se borran para mantener la integridad.