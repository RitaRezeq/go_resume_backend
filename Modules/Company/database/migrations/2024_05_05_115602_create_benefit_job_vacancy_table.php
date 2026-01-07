<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('benefit_job_vacancy', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->references('id')->on('job_vacancies');
            $table->foreignId('benefit_id')->references('id')->on('benefits');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('benefit_job_vacancy');
    }
};
