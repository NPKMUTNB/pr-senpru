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
        Schema::create('faculty_research', function (Blueprint $table) {
            $table->id('research_id');
            $table->unsignedBigInteger('faculty_id');
            $table->string('title_th');
            $table->string('title_en');
            $table->text('description_th')->nullable();
            $table->text('description_en')->nullable();
            $table->date('publication_date')->nullable();
            $table->timestamps();
            
            $table->foreign('faculty_id')->references('faculty_id')->on('faculty_members')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faculty_research');
    }
};
