<?php

use App\CommentsQuery;
use PHPUnit\Framework\TestCase;

final class CommentsQueryTest extends TestCase
{
    public function testReqSec01MaliciousPostIdDoesNotAlterSql(): void
    {
        $this->assertSame('SELECT * FROM comments WHERE post_id = ?', CommentsQuery::sql(), 'REQ-SEC-01');
        $this->assertSame('1 OR 1=1--', CommentsQuery::parameter('1 OR 1=1--'), 'REQ-SEC-01');
    }
}
