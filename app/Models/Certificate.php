<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Certificate extends Model {
 protected $guarded=['id'];protected $hidden=['verification_code','revocation_reason'];
 protected function casts():array{return ['completed_on'=>'date','issued_on'=>'date','revoked_at'=>'datetime'];}
 public function getRouteKeyName():string{return 'public_id';}
 public function number():string{return 'SAP-C-'.str_pad($this->id,6,'0',STR_PAD_LEFT);}
}
