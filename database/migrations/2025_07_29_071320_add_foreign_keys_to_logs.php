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
        Schema::table('logs', function (Blueprint $table) {
            $table->unsignedBigInteger('award_id')->nullable();
            
            $table->foreign('award_id')
                ->references('award_id')
                ->on('awards')
                ->onDelete('cascade');

            $table->unsignedBigInteger('certificate_id')->nullable();
            
            $table->foreign('certificate_id')
                ->references('certificate_id')
                ->on('certificates')
                ->onDelete('cascade');

            $table->unsignedBigInteger('research_id')->nullable();
            
            $table->foreign('research_id')
                ->references('research_id')
                ->on('research')
                ->onDelete('cascade');

            $table->unsignedBigInteger('gallery_id')->nullable();

            $table->foreign('gallery_id')
                ->references('gallery_id')
                ->on('galleries')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('logs', function (Blueprint $table) {
            //
        });
    }
};
