<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('certification_type', 80)->index();
            $table->foreignId('study_program_id')->nullable()->constrained('study_programs')->nullOnDelete();
            $table->string('organizer', 120);
            $table->string('instructor', 120);
            $table->date('start_date')->index();
            $table->date('end_date');
            $table->string('schedule_time', 80)->default('08.00 - 16.00 WITA');
            $table->string('location', 160);
            $table->string('mode', 20)->default('offline')->index();
            $table->unsignedInteger('quota')->default(30);
            $table->unsignedBigInteger('fee')->default(0);
            $table->string('status', 20)->default('open')->index();
            $table->string('registration_link', 255)->nullable();
            $table->text('description');
            $table->text('syllabus')->nullable();
            $table->string('poster_path')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};
