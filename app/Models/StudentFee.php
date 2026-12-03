<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StudentFee extends Model {
 protected $fillable=['student_id','programme_id','student_name','programme_title','label','amount_paise','due_date'];
 protected function casts():array {return ['due_date'=>'date','paid_at'=>'datetime','is_test'=>'boolean','amount_paise'=>'integer'];}
 public function student(){return $this->belongsTo(User::class,'student_id');}
 public function programme(){return $this->belongsTo(Programme::class);}
 public function number():string{return 'FEE-'.str_pad($this->id,6,'0',STR_PAD_LEFT);}
 public function receiptNumber():string{return 'SAP-R-'.str_pad($this->id,6,'0',STR_PAD_LEFT);}
 public function amount():string{return number_format($this->amount_paise/100,2);}
}
