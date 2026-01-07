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
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('company_name')->nullable();
            $table->boolean('currently_in')->default(1);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->foreignId('applicant_id')->references('id')->on('applicants');
            $table->foreignId('work_field_id')->nullable()->references('id')->on('work_fields')->nullOnDelete();
            $table->foreignId('region_id')->nullable()->references('id')->on('regions');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
