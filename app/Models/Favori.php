<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favori extends Model
{
    //
    protected $table = 'favoris';
    protected $fillable = ['session_id', 'user_id', 'produit_id'];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }
}
