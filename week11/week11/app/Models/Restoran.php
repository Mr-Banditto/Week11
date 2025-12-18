<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restoran extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'alamat',
        'no_telp'
    ];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}
