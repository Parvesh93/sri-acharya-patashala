<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Donation extends Model {
 protected $fillable=['public_id','donation_purpose_id','purpose_title','donor_name','email','phone','amount_paise'];
 protected function casts():array{return ['paid_at'=>'datetime','is_test'=>'boolean','amount_paise'=>'integer'];}
 public function getRouteKeyName():string{return 'public_id';}
 public function number():string{return 'DON-'.str_pad($this->id,6,'0',STR_PAD_LEFT);}
 public function receiptNumber():string{return 'SAP-D-'.str_pad($this->id,6,'0',STR_PAD_LEFT);}
 public function amount():string{return number_format($this->amount_paise/100,2);}
}
