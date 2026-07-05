<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkLocation extends Model
{
    protected $fillable = ['name', 'type', 'address', 'description'];

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

}
