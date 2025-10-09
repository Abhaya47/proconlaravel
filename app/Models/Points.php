<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Points extends Model
{
    use HasFactory;
    //
    public $table = 'points';
    public $timestamps = false;

    protected $fillable = [
        'description',
        'wholeListId',
        'importance',
        'tag', //boolean value 0 is cons 1 is [rps
    ];

    function owner()
    {
        return $this->belongsTo('App\Models\WholeList', 'wholeListId', 'id');
    }

    protected $casts = [
        'description' => 'string',
        'wholeListId' => 'integer',
        'importance' => 'integer',
        'tag' => 'boolean',
    ];
}
