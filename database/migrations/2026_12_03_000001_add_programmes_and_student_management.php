<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        Schema::create('programmes', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->unsignedTinyInteger('duration_years')->unique(); $t->timestamps();
        });
        Schema::create('course_programme', function (Blueprint $t) {
            $t->foreignId('programme_id')->constrained()->cascadeOnDelete();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->primary(['programme_id','course_id']);
        });
        Schema::table('users', function (Blueprint $t) {
            $t->foreignId('programme_id')->nullable()->constrained()->nullOnDelete();
            $t->boolean('is_active')->default(true);
        });
        foreach ([1,3,5] as $years) {
            DB::table('programmes')->insert(['title'=>$years.'-Year Programme','duration_years'=>$years,'created_at'=>now(),'updated_at'=>now()]);
        }
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('programme_id'); $t->dropColumn('is_active');
        });
        Schema::dropIfExists('course_programme'); Schema::dropIfExists('programmes');
    }
};
