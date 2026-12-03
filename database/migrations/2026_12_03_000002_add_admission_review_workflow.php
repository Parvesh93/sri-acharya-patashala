<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('admission_enquiries',function(Blueprint $t){
            $t->string('status',20)->default('pending')->index();
            $t->foreignId('requested_programme_id')->nullable()->constrained('programmes')->nullOnDelete();
            $t->foreignId('student_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('reviewed_at')->nullable();
            $t->text('review_notes')->nullable();
        });
    }
    public function down(): void {
        Schema::table('admission_enquiries',function(Blueprint $t){
            $t->dropConstrainedForeignId('requested_programme_id');
            $t->dropConstrainedForeignId('student_id');
            $t->dropConstrainedForeignId('reviewed_by');
            $t->dropIndex(['status']);
            $t->dropColumn(['status','reviewed_at','review_notes']);
        });
    }
};
