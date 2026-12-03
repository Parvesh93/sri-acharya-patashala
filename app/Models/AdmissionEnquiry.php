<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdmissionEnquiry extends Model {
    protected $fillable=['student_name','guardian_name','age','phone','email','location','message','requested_programme_id'];
    protected function casts(): array { return ['reviewed_at'=>'datetime']; }
    public function requestedProgramme() { return $this->belongsTo(Programme::class,'requested_programme_id'); }
    public function student() { return $this->belongsTo(User::class,'student_id'); }
    public function reviewer() { return $this->belongsTo(User::class,'reviewed_by'); }
}
