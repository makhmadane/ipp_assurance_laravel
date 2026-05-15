<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assurance extends Model
{
    use HasFactory;

    protected $fillable = ['libelle','montant','bonus','type_id','image'];

    function type(){
        return $this->belongsTo('App\Models\Type');
    }

}
