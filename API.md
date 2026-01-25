# 🛣️ Sistema de Rutes (Endpoints)

L'aplicació utilitza un Front Controller (\`index.php\`) i un Router amb suport per a paràmetres dinàmics.

### 📖 Rutes Públiques
- \`GET /\`: Pàgina principal.
- \`GET /posts\`: Llistat paginat.
- \`GET /posts/{slug}\`: Detall del post.
- \`GET /search\`: Cerca (\`?q=...\`).

### 🔐 Autenticació
- \`GET /login\` / \`POST /login\`: Accés d'usuaris.
- \`POST /logout\`: Tancament de sessió.

### 📝 Gestió (Privat)
- \`GET /my-posts\`: Llistat de l'autor.
- \`POST /my-posts/{id}/update\`: Edició de contingut.
- \`POST /my-posts/{id}/delete\`: Eliminació física.