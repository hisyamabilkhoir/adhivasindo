<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reports extends Model
{
    use HasFactory;

    // Semua kolom bisa mass-assignment
    protected $guarded = [];

    // relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // relasi ke Classes
    public function class()
    {
        return $this->belongsTo(Classes::class);
    }

    // relasi ke Moduls
    public function modul()
    {
        return $this->belongsTo(Moduls::class);
    }
}
