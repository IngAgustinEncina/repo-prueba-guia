<?php

namespace App;

final class CommentsQuery
{
    public static function sql(): string
    {
        return 'SELECT * FROM comments WHERE post_id = ?';
    }

    public static function parameter(string $postId): string
    {
        return $postId;
    }
}
