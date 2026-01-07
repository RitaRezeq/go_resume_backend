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
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id()->index();
            $table->text('description')->nullable();
            $table->integer('work_hours')->nullable();
            $table->integer('experience_years')->nullable();
            $table->string('position');
            $table->double('min_salary');
            $table->double('max_salary');
            $table->double('expected_min_salary')->nullable();
            $table->double('expected_max_salary')->nullable();
            $table->double('expected_salary')->nullable();
            $table->enum('gender', ['f', 'm'])->nullable();
            $table->enum('status', ['open', 'closed'])->default('open')->nullable();
            $table->enum('compensation', ['hourly_pay', 'salary']);
            $table->enum('type', ['contract', 'full_time', 'part_time', 'task_based', 'out_sourcing']);
            $table->date('start_date')->nullable();
            $table->foreignId('company_id')->references('id')->on('companies');
            $table->foreignId('work_field_id')->nullable()->references('id')->on('work_fields')->nullOnDelete();
            $table->foreignId('city_id')->nullable()->references('id')->on('cities')->nullOnDelete();
            $table->string('location')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
