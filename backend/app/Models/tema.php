<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tema extends Model
{
    /** @use HasFactory<\Database\Factories\TemaFactory> */
    use HasFactory;

    protected $fillable = [
        'temaId',
        'tema_nev'
    ];

    public function szavak(){
        
        return $this->hasMany(Szavak::class,'temaId');
    
    }
}
