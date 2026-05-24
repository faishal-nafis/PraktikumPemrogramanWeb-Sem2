<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    // Baris ini wajib ditambahkan agar model tahu tabel mana yang diakses
    protected $table = 'tblbuku';
}