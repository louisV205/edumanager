<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('notification_recipients', 'archived_at')) {
            Schema::table('notification_recipients', fn (Blueprint $table) => $table->timestamp('archived_at')->nullable());
        }
        Schema::create('grade_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained('course_sections')->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained('lecturers')->cascadeOnDelete();
            $table->string('action');
            $table->json('scores');
            $table->timestamp('created_at');
            $table->index(['section_id', 'lecturer_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_versions');
        Schema::table('notification_recipients', fn (Blueprint $table) => $table->dropColumn('archived_at'));
    }
};
