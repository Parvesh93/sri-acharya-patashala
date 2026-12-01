<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
    Schema::table('users',fn(Blueprint $t)=>$t->string('role')->default('student'));
    Schema::create('courses',function(Blueprint $t){$t->id();$t->string('title');$t->string('slug')->unique();$t->text('summary')->nullable();$t->unsignedInteger('sort_order')->default(0);$t->boolean('is_active')->default(true);$t->timestamps();});
    Schema::create('course_materials',function(Blueprint $t){$t->id();$t->foreignId('course_id')->constrained()->cascadeOnDelete();$t->string('title');$t->text('description')->nullable();$t->string('file_path');$t->string('original_filename');$t->timestamps();});
    Schema::create('contact_enquiries',function(Blueprint $t){$t->id();$t->string('name');$t->string('email');$t->string('phone')->nullable();$t->text('message');$t->timestamps();});
    Schema::create('admission_enquiries',function(Blueprint $t){$t->id();$t->string('student_name');$t->string('guardian_name');$t->unsignedTinyInteger('age');$t->string('phone');$t->string('email')->nullable();$t->string('location');$t->text('message')->nullable();$t->timestamps();});
 }
 public function down():void {Schema::dropIfExists('admission_enquiries');Schema::dropIfExists('contact_enquiries');Schema::dropIfExists('course_materials');Schema::dropIfExists('courses');Schema::table('users',fn(Blueprint $t)=>$t->dropColumn('role'));}
};
