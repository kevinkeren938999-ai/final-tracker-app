<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterSite extends Model
{
    public function sapData()
{
    // Satu Site memiliki satu data SAP
    return $this->hasOne(SapData::class, 'site_id', 'site_id');
}
    use HasFactory;

    protected $guarded = ['id'];
}

// Di dalam file app/Models/MasterSite.php
