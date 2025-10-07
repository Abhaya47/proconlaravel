<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Points extends Model
{
    //
    public $table = 'points';
    public $timestamps = false;

    protected $fillable = [
        'description',
        'wholeListId',
        'importance',
        'tag',
    ];

    function owner()
    {
        return $this->belongsTo('App\Models\WholeList', 'wholeListId', 'id');
    }

    protected $casts = [
        'description' => 'string',
        'wholeListId' => 'integer',
        'importance' => 'integer',
        'tag' => 'string',
    ];
}
