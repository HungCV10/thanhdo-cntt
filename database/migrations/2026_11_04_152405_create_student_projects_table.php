<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('student_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title', 500);
            $table->string('slug', 500)->unique();
            $table->string('thumbnail')->nullable();
            $table->text('problem_statement')->nullable();
            $table->text('solution')->nullable();
            $table->text('technologies')->nullable(); // comma-separated
            $table->text('team_members')->nullable();
            $table->string('academic_year', 20)->nullable();
            $table->string('video_url', 500)->nullable();
            $table->string('demo_url', 500)->nullable();
            $table->string('github_url', 500)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('student_projects'); }
};
