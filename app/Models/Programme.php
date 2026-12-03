<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Programme extends Model {
    protected $fillable=['title','duration_years'];
    public function courses() { return $this->belongsToMany(Course::class); }
}
