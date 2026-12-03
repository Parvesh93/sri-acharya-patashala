<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::create('projects',function(Blueprint $t){
   $t->id();$t->string('title',160);$t->string('slug',190)->unique();$t->string('category',20)->default('project');$t->string('summary',500);$t->text('description');$t->string('location',160)->nullable();$t->date('event_date')->nullable();$t->string('status',20)->default('draft')->index();$t->boolean('featured')->default(false);$t->timestamp('published_at')->nullable();$t->timestamps();
  });
  Schema::create('project_images',function(Blueprint $t){
   $t->id();$t->foreignId('project_id')->constrained()->cascadeOnDelete();$t->string('path');$t->string('alt_text',200)->nullable();$t->unsignedInteger('sort_order')->default(0);$t->boolean('is_cover')->default(false);$t->timestamps();
  });
 }
 public function down():void {Schema::dropIfExists('project_images');Schema::dropIfExists('projects');}
};
