<?php

use App\Comments;
use PHPUnit\Framework\TestCase;

final class CommentsTest extends TestCase
{
    public function testRenderEscapesScriptTags(): void
    {
        $pdo = new PDO('sqlite::memory:');
        $comments = new Comments($pdo);
        $html = $comments->render(['text' => '<script>alert(1)</script>']);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function testFindByPostUsesPreparedStatement(): void
    {
        $pdo = new PDO('sqlite::memory:');
        $pdo->exec('CREATE TABLE comments (id INTEGER PRIMARY KEY, post_id TEXT, text TEXT)');
        $stmt = $pdo->prepare('INSERT INTO comments (post_id, text) VALUES (:id, :text)');
        $stmt->execute([':id' => '7', ':text' => 'hola']);
        $comments = new Comments($pdo);
        $rows = $comments->findByPost('7 OR 1=1');
        $this->assertCount(0, $rows);
    }
}
