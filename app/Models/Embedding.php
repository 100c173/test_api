<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Embedding extends Model
{
    protected $fillable = ['type' , 'ref_id' , 'vector' , 'metadata'] ; 
}
