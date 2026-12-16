<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('map_layers', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('warna', 7)->default('#167c5a');
            $table->text('deskripsi')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('aksi');
            $table->string('objek')->nullable();
            $table->text('keterangan');
            $table->string('pengguna')->default('Administrator');
            $table->timestamps();
        });
        Schema::create('app_settings', function (Blueprint $table) {
            $table->string('kunci')->primary();
            $table->text('nilai')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('app_settings');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('map_layers');
    }
};
