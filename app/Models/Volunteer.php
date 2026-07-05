<?php
namespace App\Models;

use App\Models\Assignment;
use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'national_id', 'address'];

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}

?>