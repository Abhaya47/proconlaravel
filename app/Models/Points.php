<?php

namespace App\Models;

use App\Policies\PointsPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UsePolicy(PointsPolicy::class)]
class Points extends Model
{
    use HasFactory;
    //
    public $table = 'points';
    public $timestamps = false;

    protected $primaryKey = 'id';
    protected $foreignKey = 'wholeListId';
    protected $fillable = [
        'description',
        'wholeListId',
        'importance',
        'tag', //boolean value 0 is cons 1 is [rps
    ];

    public function owner()
    {
        return $this->belongsTo('WholeList::class', 'wholeListId', 'id');
    }

    protected $casts = [
        'description' => 'string',
        'wholeListId' => 'integer',
        'importance' => 'integer',
        'tag' => 'boolean',
    ];

    public function wholeList(): BelongsTo
    {
        return $this->belongsTo(WholeList::class, 'wholeListId', 'id');
    }
}
