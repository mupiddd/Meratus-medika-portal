<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('institution_name')->default('Akademi Keperawatan Meratus Medika');
            $table->string('tagline')->default('Excellence in Modern Healthcare & Clinical Mastery');
            $table->string('director_name')->default('Ns. dr. H. Rahmadani Pratama, M.Kep.');
            $table->string('director_title')->default('Direktur Akademi Keperawatan Meratus Medika');
            $table->text('director_message');
            $table->string('director_photo_path')->nullable();
            $table->text('vision');
            $table->text('mission');
            $table->text('history')->nullable();
            $table->string('address');
            $table->string('phone', 60);
            $table->string('email', 120);
            $table->string('operating_hours', 120)->default('Senin - Jumat, 08.00 - 16.30 WITA');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
