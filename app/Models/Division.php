<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $fillable = ['name'];

    /**
     * Relasi: satu divisi punya banyak karyawan.
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
