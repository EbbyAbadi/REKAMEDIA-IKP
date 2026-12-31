<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Platform extends Model
{
    protected $fillable = ['nama_platform'];

    public function publikasis()
    {
        return $this->hasMany(Publikasi::class);
    }
}