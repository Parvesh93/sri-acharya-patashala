<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GatewaySetting extends Model {
 protected $hidden=['secret'];
 protected function casts():array {return ['secret'=>'encrypted','enabled'=>'boolean'];}
 public static function fromRow(self $row):array {
    return ['enabled'=>$row->enabled,'key'=>$row->key_id ?: config('fees.key'),'secret'=>$row->key_id ? $row->secret : config('fees.secret')];
 }
 public static function credentials():array {return self::fromRow(self::findOrFail(1));}
}
