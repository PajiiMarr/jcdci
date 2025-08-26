<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Objectives extends Model
{
    protected $table = 'objectives';
    protected $primaryKey = 'id';
    protected $fillable = ['description'];
    public $timestamps = false; 
}
