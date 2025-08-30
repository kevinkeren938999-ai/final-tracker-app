<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pic extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'phone', // <-- Daftarkan kolom 'phone'
    ];

    /**
     * Mendefinisikan relasi: Setiap Pic bisa "memiliki banyak" Ticket.
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
