<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // int auto increment
            $table->string('email', 255)->nullable()->unique();
            $table->string('hashed_password', 255);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->string('reset_token', 255)->nullable();

            // Index tambahan supaya mirip struktur di soal
            $table->index('email', 'idx_email');

            // Tidak pakai updated_at (biar mirip struktur di soal)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
