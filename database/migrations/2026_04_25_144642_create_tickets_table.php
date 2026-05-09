<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            // user_id akan berelasi dengan tabel users (pembuat tiket)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('category');
            $table->string('location');
            $table->text('description');
            $table->string('photo_path')->nullable(); // nullable = boleh kosong (jika tidak ada foto)
            // Status menggunakan enum agar isinya hanya boleh 3 pilihan ini
            $table->enum('status', ['pending', 'in_progress', 'resolved'])->default('pending');
            $table->timestamps(); // otomatis membuat kolom created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
