<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Research extends Model
{
    protected $primaryKey = 'research_id';
    protected $fillable = [
        'title',
        'presenter',
        'date',
        'description',
    ];
    public $timestamps = false;

    public function media(): HasMany
    {
        return $this->hasMany(Media::class, 'research_id');
    }
}
