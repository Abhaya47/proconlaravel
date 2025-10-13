<?php

namespace Tests\Unit;

use App\Models\Comment;
use Tests\TestCase;

class CommentPostTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $comment= new Comment([
            'uid'=>110,
            'listId'=>155,
            'comment'=>"Kill yourself",
            'likes'=>1,
            'dislikes'=>0
        ]);
        /**
         * @var $comment
         */
        $this->assertEquals(110, $comment->uid);
        $this->assertEquals(155, $comment->listId);
        $this->assertEquals("Kill yourself", $comment->comment);
        $this->assertEquals(1, $comment->likes);
        $this->assertEquals(0, $comment->dislikes);
    }
}
