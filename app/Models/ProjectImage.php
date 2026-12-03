<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProjectImage extends Model {
 protected $fillable=['path','alt_text','sort_order','is_cover'];
 protected function casts():array{return ['is_cover'=>'boolean'];}
 public function project(){return $this->belongsTo(Project::class);}
}
