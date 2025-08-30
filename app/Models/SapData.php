<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class SapData extends Model
{
    use HasFactory;
    protected $table = 'sap_data';
    protected $fillable = ['site_id', 'no_sap', 'sap_pic', 'activity', 'active_until'];
}
{
    use HasFactory;
}
