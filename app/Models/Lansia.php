<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lansia extends Model
{
    protected $table = 'lansia';

    protected $fillable = [
        'nama','umur','latitude','longitude'
    ];
}