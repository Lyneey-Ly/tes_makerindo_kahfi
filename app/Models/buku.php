<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class buku extends Model
{
   

protected $fillable = ['judul', 'penulis', 'isbn', 'tahun_terbit', 'sampul_buku', 'status', 'rak_buku_id'];
    public function rak_buku() 
    {
        return $this->belongsTo(rak_buku::class, 'rak_buku_id');
    }
}
