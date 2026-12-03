<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
    Schema::table('programmes',fn(Blueprint $t)=>$t->unsignedBigInteger('fee_paise')->default(0));
    Schema::create('student_fees',function(Blueprint $t){
        $t->id(); $t->foreignId('student_id')->constrained('users')->restrictOnDelete();
        $t->foreignId('programme_id')->constrained()->restrictOnDelete();
        $t->string('student_name'); $t->string('programme_title'); $t->string('label',150);
        $t->unsignedBigInteger('amount_paise'); $t->date('due_date')->nullable();
        $t->string('status',20)->default('due')->index();
        $t->string('gateway_order_id')->nullable()->unique(); $t->string('gateway_payment_id')->nullable()->unique();
        $t->boolean('is_test')->default(false); $t->string('payment_method',30)->nullable(); $t->string('payment_reference')->nullable();
        $t->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
        $t->timestamp('paid_at')->nullable(); $t->timestamps();
        $t->unique(['student_id','label']);
    });
 }
 public function down():void {Schema::dropIfExists('student_fees');Schema::table('programmes',fn(Blueprint $t)=>$t->dropColumn('fee_paise'));}
};
