<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::create('certificates',function(Blueprint $t){
   $t->id();$t->uuid('public_id')->unique();$t->string('verification_code',64)->unique();
   $t->foreignId('student_id')->constrained('users')->restrictOnDelete();
   $t->foreignId('programme_id')->constrained()->restrictOnDelete();
   $t->string('student_name');$t->string('programme_title');$t->unsignedTinyInteger('duration_years');
   $t->date('completed_on');$t->date('issued_on');$t->string('signatory_name',150);$t->string('signatory_designation',120);
   $t->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
   $t->timestamp('revoked_at')->nullable();$t->foreignId('revoked_by')->nullable()->constrained('users')->nullOnDelete();$t->text('revocation_reason')->nullable();$t->timestamps();
   $t->index(['student_id','programme_id','revoked_at']);
  });
 }
 public function down():void{Schema::dropIfExists('certificates');}
};
