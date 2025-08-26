<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Certificates extends Model
{
    protected $table = 'certificates';
    protected $primaryKey = 'certificate_id';
    protected $fillable = [
        'title',
    ];
    public $timestamps = false; // Disable automatic timestamps

    public function media(): HasOne
    {
        return $this->hasOne(Media::class, 'certificate_id');
    }
}
