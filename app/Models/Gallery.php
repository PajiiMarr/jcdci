<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gallery extends Model
{
    protected $primaryKey = 'gallery_id';
    public $timestamps = false;

    public function media(): HasMany
    {
        return $this->hasMany(Media::class, 'gallery_id');
    }
}
