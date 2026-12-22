<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->string('import_source_hash', 64)->nullable()->unique();
            $table->string('import_content_hash', 64)->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->dropUnique(['import_source_hash']);
            $table->dropUnique(['import_content_hash']);
            $table->dropColumn(['import_source_hash', 'import_content_hash']);
        });
    }
};
