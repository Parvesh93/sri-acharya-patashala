<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Project extends Model {
 protected $fillable=['title','slug','category','summary','description','location','event_date','status','featured','published_at'];
 protected function casts():array{return ['event_date'=>'date','published_at'=>'datetime','featured'=>'boolean'];}
 public function images(){return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');}
 public function cover(){return $this->hasOne(ProjectImage::class)->ofMany(['id'=>'min'],fn($q)=>$q->where('is_cover',true));}
 public function scopePublished($query){return $query->where('status','published')->whereNotNull('published_at')->where('published_at','<=',now());}
 public function isPublished():bool{return $this->status==='published' && $this->published_at && $this->published_at->lte(now());}
}
