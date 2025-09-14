<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Schedules extends Model
{
    use HasFactory;

    // Semua kolom bisa mass-assignment
    protected $guarded = [];

    /**
     * image
     *
     * @return Attribute
     */
    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn($image) => url('/storage/schedules/' . $image),
        );
    }

    // relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
