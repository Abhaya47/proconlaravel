<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WholeList extends Model
{
    use HasFactory;
    //entities
    public $table = "wholeList";

    public $timestamps = false;
    protected $primaryKey = 'id';
    protected $foreignKey = 'uid';

    protected $fillable = [
        'name',
        'description',
        'uid',
        'created'
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'uid', 'id');
    }

    protected $casts = [
        'uid' => 'integer',
        'name' => 'string',
        'description' => 'string',
        'created' => 'datetime'
    ];

    function name(): Attribute
    {
        return Attribute::set(
            fn(string $value): string => strtolower($value),
        );
    }

    public function points()
    {
        return $this->hasMany(Points::class , 'wholeListId', 'id');
    }

    public function comments(){
        return $this->hasMany(Comment::class , 'wholeListId', 'id');
    }

    public function users(){
        return $this->belongsTo(User::class, 'uid', 'id');
    }
}
