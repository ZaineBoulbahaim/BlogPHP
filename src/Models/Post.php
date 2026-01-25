<?php

namespace App\Models;

class Post extends BaseModel
{
    protected string $table = 'posts'; // Tabla asociada al modelo

    // =========================
    // MÉTODOS EXISTENTES
    // =========================
    
    public function getPublished(): array
    {
        // Devuelve todos los posts publicados ordenados por fecha
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE status = 'published' ORDER BY published_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findBySlug(string $slug): ?array
    {
        // Obtiene un post con datos del autor por slug
        $sql = "SELECT p.*, u.name AS author_name, u.avatar AS author_avatar
                FROM {$this->table} p
                JOIN users u ON p.author_id = u.id
                WHERE p.slug = :slug
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':slug', $slug);
        $stmt->execute();

        $post = $stmt->fetch();
        return $post ?: null;
    }

    public function getByUser(int $userId): array
    {
        // Obtiene todos los posts de un usuario ordenados por fecha
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE author_id = :userId ORDER BY created_at DESC"
        );
        $stmt->bindValue(':userId', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function updatePost(int $id, array $data): bool
    {
        // Actualiza un post con los datos proporcionados
        $columns = [];
        foreach ($data as $key => $val) {
            $columns[] = "$key = :$key";
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $columns) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        foreach ($data as $key => $val) {
            $stmt->bindValue(":$key", $val);
        }
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function deletePost(int $id): bool
    {
        // Elimina un post por su ID
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    /**
     * Alternar estado de publicación
     */
    public function toggleStatus(int $id, string $status): bool
    {
        // Actualiza el estado del post y published_at si se publica
        if ($status === 'published') {
            $sql = "UPDATE {$this->table} 
                    SET status = :status, published_at = NOW() 
                    WHERE id = :id";
        } else {
            $sql = "UPDATE {$this->table} 
                    SET status = :status 
                    WHERE id = :id";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function generateSlug(string $title): string
    {
        // Genera un slug único a partir del título
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        return $slug . '-' . uniqid();
    }

    // =========================
    // 🆕 NUEVO: contar posts publicados con filtros
    // =========================
    public function countPublishedFiltered(?string $search = null): int
    {
        // Cuenta posts publicados, opcionalmente filtrados por búsqueda
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE status = 'published'";
        $params = [];

        if ($search) {
            $sql .= " AND (title LIKE :search1 OR content LIKE :search2)";
            $searchTerm = '%' . $search . '%';
            $params['search1'] = $searchTerm;
            $params['search2'] = $searchTerm;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    // =========================
    // 🆕 NUEVO: posts publicados paginados + filtros
    // =========================
    public function getPublishedPaginated(
        int $limit,
        int $offset,
        ?string $search = null,
        string $order = 'desc'
    ): array {
        // Obtiene posts publicados con paginación y búsqueda opcional
        $orderSql = $order === 'asc' ? 'ASC' : 'DESC';

        $sql = "SELECT p.*, u.name AS author_name, u.avatar AS author_avatar
                FROM {$this->table} p
                JOIN users u ON p.author_id = u.id
                WHERE p.status = 'published'";

        if ($search) {
            $sql .= " AND (p.title LIKE :search1 OR p.content LIKE :search2 OR u.name LIKE :search3)";
        }

        $sql .= " ORDER BY p.published_at $orderSql LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);

        if ($search) {
            $searchTerm = '%' . $search . '%';
            $stmt->bindValue(':search1', $searchTerm);
            $stmt->bindValue(':search2', $searchTerm);
            $stmt->bindValue(':search3', $searchTerm);
        }

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Incrementar visualizaciones de un post
     */
    public function incrementViews(int $id): bool
    {
        // Suma 1 al contador de vistas de un post
        $stmt = $this->db->prepare("UPDATE posts SET views_count = views_count + 1 WHERE id = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    /**
     * Buscar posts por título o contenido
     */
    public function search(string $query): array
    {
        // Busca posts publicados que coincidan con la consulta
        $stmt = $this->db->prepare("
            SELECT * FROM posts 
            WHERE status = 'published' 
            AND (title LIKE :query OR content LIKE :query)
            ORDER BY published_at DESC
        ");
        $stmt->bindValue(':query', '%' . $query . '%');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtener post por slug
     */
    public function getBySlug(string $slug): ?array
    {
        // Devuelve un post por slug o null si no existe
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE slug = :slug LIMIT 1");
        $stmt->bindValue(':slug', $slug);
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }

    public function getRecent(int $limit = 6): array
    {
        // Devuelve los últimos posts publicados con datos de autor
        $stmt = $this->db->prepare("
            SELECT 
                posts.*, 
                users.name AS author_name,
                users.avatar AS author_avatar
            FROM posts
            JOIN users ON users.id = posts.author_id
            WHERE posts.status = 'published'
            ORDER BY posts.published_at DESC
            LIMIT :limit
        ");

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
