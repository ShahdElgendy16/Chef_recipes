<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;
    protected $table='recipe';
    protected $fillable=['name','ingredients','steps','image','admin_id'];
    public $timestamps=false;
    public function admin(){
        return $this->belongsTo(Admin::class);
    }
    public function favourites(){
        return $this->hasMany(Favourite::class);
    }
}
