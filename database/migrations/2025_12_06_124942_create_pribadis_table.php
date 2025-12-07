<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TABEL SUDAH ADA — MIGRATION DINONAKTIFKAN
        // Schema::create('pribadis', function (Blueprint $table) {});
    }

    public function down(): void
    {
        // Jangan drop tabel
        // Schema::dropIfExists('pribadis');
    }
};
