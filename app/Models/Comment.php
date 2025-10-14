<?php

namespace App\Models;

use App\Policies\CommentPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(CommentPolicy::class)]
class Comment extends Model
{
    //

    public $table = 'comments';

    protected $primaryKey = 'id';
    protected $foreignKey = ['uid','listid'];

    public $fillable = [
        'uid',
        'listId',
        'comment',
        'likes',
        'dislikes'
    ];
    protected $casts = [
        'uid' => 'integer',
        'listId' => 'integer',
        'comment' => 'string',
        'likes' => 'integer',
        'dislikes' => 'integer'
    ];

    public function list(){
        return $this->belongsTo(WholeList::class, 'listId', 'id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'uid', 'id');
    }



}
