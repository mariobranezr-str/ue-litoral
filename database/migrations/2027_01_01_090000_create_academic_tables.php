<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grading_scales', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->decimal('min_score', 5, 2);
            $table->decimal('max_score', 5, 2);
            $table->decimal('passing_score', 5, 2);
            $table->smallInteger('decimals')->default(0);
            $table->string('rounding')->default('half_up');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('school_years', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->foreignId('grading_scale_id')->constrained()->restrictOnDelete();
            $table->boolean('is_active')->default(false);
            $table->boolean('is_closed')->default(false);
            $table->timestamps();
        });

        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_year_id')->constrained()->restrictOnDelete();
            $table->smallInteger('number');
            $table->string('name');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->boolean('is_closed')->default(false);
            $table->timestamps();
            $table->unique(['school_year_id', 'number']);
        });

        Schema::create('grade_levels', function (Blueprint $table) {
            $table->id();
            $table->string('level');
            $table->smallInteger('number');
            $table->string('name');
            $table->smallInteger('position');
            $table->unique(['level', 'number']);
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code')->unique();
            $table->string('color');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_year_id')->constrained()->restrictOnDelete();
            $table->foreignId('grade_level_id')->constrained()->restrictOnDelete();
            $table->string('parallel', 1);
            $table->smallInteger('capacity')->nullable();
            $table->foreignId('homeroom_teacher_id')->nullable()->constrained('teachers')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['school_year_id', 'grade_level_id', 'parallel']);
        });

        Schema::create('course_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained()->restrictOnDelete();
            $table->smallInteger('weekly_hours');
            $table->timestamps();
            $table->unique(['course_id', 'subject_id']);
            $table->index('teacher_id');
        });

        // Una sola gestión activa.
        DB::statement('create unique index school_years_one_active on school_years (is_active) where is_active');
        DB::statement("alter table grade_levels add constraint grade_levels_level_check check (level in ('primary', 'secondary'))");
        DB::statement("alter table grading_scales add constraint grading_scales_rounding_check check (rounding in ('half_up', 'down'))");
        DB::statement('alter table grading_scales add constraint grading_scales_range_check check (min_score < passing_score and passing_score <= max_score)');
    }

    public function down(): void
    {
        foreach (['course_subjects', 'courses', 'subjects', 'grade_levels', 'terms', 'school_years', 'grading_scales'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
