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
        Schema::create('media', function (Blueprint $table) {
            $table->id('media_id');
            $table->unsignedBigInteger('mediaable_id');
            $table->string('mediaable_type');
            $table->string('file_path');
            $table->string('file_type')->check('file_type IN ("image", "video")');
            $table->boolean('is_cover')->default(false);
            $table->timestamps();
            
            $table->index(['mediaable_id', 'mediaable_type'], 'media_mediaable_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
