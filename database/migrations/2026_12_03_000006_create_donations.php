<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema,DB};
return new class extends Migration {
 public function up():void {
  Schema::create('donation_purposes',function(Blueprint $t){$t->id();$t->string('title',150)->unique();$t->text('description')->nullable();$t->boolean('is_active')->default(true);$t->timestamps();});
  Schema::create('donations',function(Blueprint $t){
   $t->id();$t->uuid('public_id')->unique();$t->foreignId('donation_purpose_id')->constrained()->restrictOnDelete();$t->string('purpose_title');$t->string('donor_name',150);$t->string('email')->nullable();$t->string('phone',30)->nullable();$t->unsignedBigInteger('amount_paise');$t->string('status',20)->default('pending')->index();$t->boolean('is_test')->default(false);$t->string('gateway_order_id')->nullable()->unique();$t->string('gateway_payment_id')->nullable()->unique();$t->string('payment_method',30)->nullable();$t->string('payment_reference')->nullable();$t->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();$t->timestamp('paid_at')->nullable();$t->timestamps();
  });
  foreach(['General support','Student education','Food and residential care'] as $title) DB::table('donation_purposes')->insert(['title'=>$title,'created_at'=>now(),'updated_at'=>now()]);
 }
 public function down():void {Schema::dropIfExists('donations');Schema::dropIfExists('donation_purposes');}
};
