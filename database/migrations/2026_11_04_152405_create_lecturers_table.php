<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('lecturers');
    }

    public function down(): void
    {
        Schema::dropIfExists('lecturers');
    }
};
