<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Leadership extends Model
{
    protected $primaryKey = "leadership_id";
    protected $fillable = [
        'name',
        'position',
        'description',
    ];
    
    public function media()
    {
        return $this->hasOne(Media::class, 'leadership_id', 'leadership_id');
    }
}
