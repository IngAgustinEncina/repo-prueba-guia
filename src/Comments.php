<?php

namespace App;

use PDO;

final class Comments
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findByPost(string $postId): array
    {
        $stmt = $this->pdo->prepare('SELECT id, post_id, text FROM comments WHERE post_id = :id');
        $stmt->execute([':id' => $postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function render(array $comment): string
    {
        return htmlspecialchars($comment['text'] ?? '', ENT_QUOTES, 'UTF-8');
    }
}
