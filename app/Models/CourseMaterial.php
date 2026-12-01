<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class CourseMaterial extends Model {
 protected $fillable=['course_id','title','description','file_path','original_filename'];
 public function course(): BelongsTo {return $this->belongsTo(Course::class);}
}
