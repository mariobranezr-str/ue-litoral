<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->foreignId('school_year_id')->constrained()->restrictOnDelete();
            $table->date('enrolled_on');
            $table->string('status')->default('active');
            $table->timestamp('credentials_delivered_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            // Un estudiante, un curso por gestión.
            $table->unique(['student_id', 'school_year_id']);
            $table->index(['course_id', 'status']);
        });

        DB::statement("alter table enrollments add constraint enrollments_status_check check (status in ('active', 'withdrawn', 'transferred'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
