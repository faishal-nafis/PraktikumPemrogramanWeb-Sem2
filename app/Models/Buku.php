<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;
    
    protected $table = 'tblbuku';
    
    // Menonaktifkan timestamps agar tidak error saat simpan data
    public $timestamps = false; 
}