<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $fillable = ['nama', 'jenjang', 'akreditasi', 'deskripsi', 'visi', 'misi'];
}
