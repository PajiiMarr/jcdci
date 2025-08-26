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
        Schema::create('general', function (Blueprint $table) {
            $table->id();
            $table->string('official_name')->nullable();
            $table->date('date_of_establishment')->nullable();
            $table->string('registering_body')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('membership')->nullable();
            $table->string('objectives')->nullable();
            // $table->string('objectives')->nullable();

            $table->string('about_us')->nullable(); // Store about us content
            $table->string('contact_email')->nullable(); // Store contact email
            $table->string('contact_number')->nullable(); // Store contact email
            $table->string('address')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('mission')->nullable();
            $table->string('vision')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general');
    }
};
