<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Course extends Model {
 protected $fillable=['title','slug','summary','sort_order','is_active'];
 protected function casts():array{return ['is_active'=>'boolean'];}
 public function materials(): HasMany {return $this->hasMany(CourseMaterial::class);}
}
