<?php

namespace Tests\Unit;

use App\Models\Comment;
use PHPUnit\Framework\TestCase;

class CommentEditTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $comment= new Comment([
            'uid'=>110,
            'listId'=>155,

        ]);
        $this->assertTrue(true);
    }
}
