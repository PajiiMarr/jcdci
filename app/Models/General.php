<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class General extends Model
{
    protected $table = 'general';
    protected $primaryKey = 'id';
    protected $fillable = [
        'official_name',
        'date_of_establishment',
        'registering_body',
        'registration_number',
        'membership',
        'objectives',
        'about_us',
        'contact_email',
        'contact_number',
        'address',
        'logo_path',
        'mission',
        'vision',
    ];
    public $timestamps = false;

    public function media(): HasMany
    {
        return $this->hasMany(Media::class, 'general_id');
    }
}
