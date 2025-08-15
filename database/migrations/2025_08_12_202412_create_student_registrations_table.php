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
        Schema::create('student_registrations', function (Blueprint $table) {
            $table->id();
            // Data Diri Siswa
            $table->string('name');
            $table->string('nisn')->unique();
            $table->string('gender'); // Laki-laki / Perempuan
            $table->string('birth_place');
            $table->date('birth_date');
            $table->string('religion');
            $table->text('address');

            // Data Orang Tua
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('parent_phone');

            // Data Sekolah Asal
            $table->string('previous_school');

            // Path Dokumen
            $table->string('path_photo')->nullable();
            $table->string('path_birth_certificate')->nullable(); // Akta Kelahiran
            $table->string('path_family_card')->nullable(); // Kartu Keluarga

            // Status Pendaftaran
            $table->string('status')->default('pending'); // pending, verified, accepted, rejected

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_registrations');
    }
};