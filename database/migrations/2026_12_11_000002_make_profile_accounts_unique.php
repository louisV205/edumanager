<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['students', 'lecturers'] as $name) {
            if (DB::table($name)->select('user_id')->groupBy('user_id')->havingRaw('COUNT(*) > 1')->get()->isNotEmpty()) {
                throw new RuntimeException("Có tài khoản liên kết với nhiều hồ sơ trong {$name}. Hãy đối chiếu dữ liệu trước khi migrate.");
            }
        }

        foreach (['students', 'lecturers'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->unique('user_id'));
        }
    }

    public function down(): void
    {
        foreach (['students', 'lecturers'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropUnique(['user_id']));
        }
    }
};
