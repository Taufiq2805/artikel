<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;
    protected $fillable = ['id','kategori'];
    public $timestamps = true;

     // relasi ke tabel telepon
     public function Artikel ()
     {
         return $this->hasOne(Artikel::class);
     }
}
