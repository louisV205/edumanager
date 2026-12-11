<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_gate', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_open')->default(false);
        });

        DB::table('registration_gate')->insert(['id' => 1, 'is_open' => false]);
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_gate');
    }
};
