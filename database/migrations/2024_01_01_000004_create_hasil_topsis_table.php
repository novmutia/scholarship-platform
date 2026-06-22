<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hasil_topsis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->unique()->constrained('mahasiswas')->onDelete('cascade');
            $table->decimal('nilai_preferensi', 8, 4)->default(0);
            $table->unsignedInteger('ranking')->default(0);
            $table->boolean('direkomendasikan')->default(false);
            $table->decimal('d_plus', 8, 4)->default(0);
            $table->decimal('d_minus', 8, 4)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_topsis');
    }
};
