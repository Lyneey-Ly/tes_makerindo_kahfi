<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rak_buku extends Model
{
    use HasFactory;
public function rak_buku() 
{
    return $this->belongsTo(rak_buku::class, 'rak_buku_id');
}
}
