<?php

namespace App\Models;

class Post extends BaseModel
{
    protected string $table = 'posts';

    public function getPublished(): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE status = 'published' ORDER BY published_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->findBy('slug', $slug);
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE author_id = :userId ORDER BY created_at DESC"
        );
        $stmt->bindValue(':userId', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data): bool
    {
        return parent::create($data);
    }

    public function updatePost(int $id, array $data): bool
    {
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
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function toggleStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET status = :status WHERE id = :id");
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function generateSlug(string $title): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        return $slug . '-' . time();
    }
}
