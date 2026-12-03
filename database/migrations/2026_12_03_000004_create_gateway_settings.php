<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {
    Schema::create('gateway_settings',function(Blueprint $t){
        $t->id();$t->boolean('enabled')->default(false);$t->string('key_id')->nullable();$t->text('secret')->nullable();$t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();$t->timestamps();
    });
    DB::table('gateway_settings')->insert(['id'=>1,'enabled'=>false,'created_at'=>now(),'updated_at'=>now()]);
 }
 public function down():void {Schema::dropIfExists('gateway_settings');}
};
