<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pic;
use App\Models\MasterSite;
use App\Models\TicketTracker;

class Ticket extends Model
{   
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'requestor',
        'site_id',
        'tp_id',
        'site_name',
        'tp_name',
        'activity',
        'new_extend',
        'caf_permit_lama',
        'subcont',
        'pic_id', // <-- INI YANG PALING PENTING, PASTIKAN ADA
        'request_date',
        'plan_date',
        'release_date',
        'permit_start',
        'permit_end',
        'no_permit',
        'no_permit_sap',
        'status_permit',
        'remarks',
        'link_file',
    ];

    /**
     * Relasi ke model Pic
     */
    public function pic()
    {
        return $this->belongsTo(Pic::class);
    }
    public function pics()
{
    return $this->belongsToMany(Pic::class, 'pic_ticket');
}
/**
 * Membuat "jembatan" ke tabel master_sites.
 */
public function site()
{
    // Announce: The following code assumes the model name for the 'master_sites' table is 'MasterSite'.
    // It also assumes that the key linking both tables is the 'site_id' column.
    return $this->belongsTo(\App\Models\MasterSite::class, 'site_id', 'site_id');
}

public function trackers()
    {
        return $this->hasMany(TicketTracker::class);
    }
}
