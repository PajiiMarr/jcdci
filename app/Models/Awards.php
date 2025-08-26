<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Awards extends Model
{
    protected $table = 'awards';
    protected $primaryKey = 'award_id';
    protected $fillable = [
        'year',
        'award',
        'event',
        'venue',
    ];
}
