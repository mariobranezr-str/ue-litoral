<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_profile', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('motto');
            $table->smallInteger('founded_year');
            $table->string('address');
            $table->string('phone');
            $table->string('contact_email');
            $table->char('currency', 3)->default('BOB');
            $table->string('timezone')->default('America/La_Paz');
            $table->timestamps();
        });

        // Una instalación por colegio (brief §1): la tabla admite una sola fila.
        DB::statement('CREATE UNIQUE INDEX school_profile_single_row ON school_profile ((true))');

        Schema::create('news_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('excerpt');
            $table->text('body');
            $table->string('cover_path')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_published')->default(false);
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_published', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_posts');
        Schema::dropIfExists('school_profile');
    }
};
