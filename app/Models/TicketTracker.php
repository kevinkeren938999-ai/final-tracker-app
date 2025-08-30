<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketTracker extends Model
{
    use HasFactory;

    /**
     * Memberitahu model ini untuk menggunakan tabel bernama 'tracker'.
     */
    protected $table = 'tracker';

    /**
     * Kolom yang boleh diisi.
     */
    protected $fillable = [
        'ticket_id',
        'status',
        'remarks',
        'pic_id',
    ];
}